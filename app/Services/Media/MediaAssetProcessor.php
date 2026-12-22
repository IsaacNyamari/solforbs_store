<?php

namespace App\Services\Media;

use App\Models\MediaAsset;
use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Downloads one MediaAsset, stores the validated original plus responsive
 * WebP (and optional AVIF) variants, and records the outcome. Files are
 * written to a temporary name first and moved into place only after every
 * step succeeds, so a failed attempt never replaces a good image.
 */
class MediaAssetProcessor
{
    public function __construct(protected RemoteImageDownloader $downloader) {}

    /**
     * Atomically claims the asset so concurrent workers never process it twice.
     */
    public function claim(MediaAsset $asset): bool
    {
        $claimed = MediaAsset::query()
            ->whereKey($asset->id)
            ->queueable()
            ->update([
                'status' => MediaAsset::STATUS_PROCESSING,
                'attempts' => DB::raw('attempts + 1'),
                'last_attempted_at' => now(),
                'updated_at' => now(),
            ]);

        if ($claimed === 1) {
            $asset->refresh();

            return true;
        }

        return false;
    }

    /**
     * Returns the resulting status: completed, pending (transient failure,
     * retry later) or failed (permanent, or out of attempts). Null when the
     * asset could not be claimed (already done or in progress elsewhere).
     */
    public function process(MediaAsset $asset): ?string
    {
        if (! $this->claim($asset)) {
            return null;
        }

        try {
            $image = $this->downloader->download($asset->source_url);
            $stored = $this->store($asset, $image);
        } catch (ImageDownloadException $exception) {
            return $this->recordFailure($asset, $exception->getMessage(), $exception->permanent);
        } catch (Throwable $exception) {
            report($exception);

            return $this->recordFailure($asset, 'Processing error: '.Str::limit($exception->getMessage(), 500), false);
        }

        $this->markCompleted($asset, $image, $stored);

        return MediaAsset::STATUS_COMPLETED;
    }

    /**
     * Stores an image an admin uploaded from their computer: validated exactly
     * like a downloaded image, then saved with the same WebP variants. The same
     * file uploaded twice reuses the existing asset.
     *
     * @throws ImageDownloadException when the file is not a valid image
     */
    public function storeUpload(string $contents): MediaAsset
    {
        $image = $this->downloader->validate($contents);
        $sourceUrl = MediaAsset::UPLOAD_SCHEME.$image->checksum();

        $asset = MediaAsset::query()->firstOrCreate(
            ['source_url_hash' => MediaAsset::hashUrl($sourceUrl)],
            ['source_url' => $sourceUrl, 'source_host' => MediaAsset::UPLOAD_HOST, 'status' => MediaAsset::STATUS_PROCESSING],
        );

        if ($asset->status === MediaAsset::STATUS_COMPLETED) {
            return $asset;
        }

        $this->markCompleted($asset, $image, $this->store($asset, $image));

        return $asset;
    }

    /**
     * @param  array{path: string, variants: array<int, array{width: int, height: int, webp: string, avif: string|null}>, variants_size: int}  $stored
     */
    protected function markCompleted(MediaAsset $asset, DownloadedImage $image, array $stored): void
    {
        $asset->forceFill([
            'status' => MediaAsset::STATUS_COMPLETED,
            'permanent_failure' => false,
            'path' => $stored['path'],
            'variants' => $stored['variants'],
            'mime_type' => $image->mimeType,
            'width' => $image->width,
            'height' => $image->height,
            'size_bytes' => $image->size(),
            'variants_size_bytes' => $stored['variants_size'],
            'checksum' => $image->checksum(),
            'error' => null,
            'downloaded_at' => now(),
            'verified_at' => now(),
        ])->save();
    }

    protected function recordFailure(MediaAsset $asset, string $error, bool $permanent): string
    {
        $outOfAttempts = $asset->attempts >= (int) config('media.max_attempts');
        $status = $permanent || $outOfAttempts ? MediaAsset::STATUS_FAILED : MediaAsset::STATUS_PENDING;

        $asset->forceFill([
            'status' => $status,
            'permanent_failure' => $permanent,
            'error' => Str::limit($error, 1000),
        ])->save();

        return $status;
    }

    /**
     * @return array{path: string, variants: array<int, array{width: int, height: int, webp: string, avif: string|null}>, variants_size: int}
     */
    protected function store(MediaAsset $asset, DownloadedImage $image): array
    {
        $disk = Storage::disk(config('media.disk'));
        $directory = $asset->directory();

        $originalPath = $directory.'/original.'.$image->extension;
        $this->writeAtomically($disk, $originalPath, $image->contents);

        $variants = [];
        $variantsSize = 0;
        $source = @imagecreatefromstring($image->contents);

        if ($source instanceof GdImage) {
            if (! imageistruecolor($source)) {
                imagepalettetotruecolor($source);
            }

            foreach ($this->variantWidths($image->width) as $width) {
                $resized = $width === $image->width ? $source : imagescale($source, $width, -1, IMG_BICUBIC);

                if (! $resized instanceof GdImage) {
                    continue;
                }

                imagealphablending($resized, false);
                imagesavealpha($resized, true);

                $height = imagesy($resized);
                $webp = $this->encode(fn () => imagewebp($resized, null, (int) config('media.webp_quality')));
                $webpPath = "{$directory}/w{$width}.webp";
                $this->writeAtomically($disk, $webpPath, $webp);
                $variantsSize += strlen($webp);

                $avifPath = null;

                if (config('media.avif') && function_exists('imageavif')) {
                    $avif = $this->encode(fn () => imageavif($resized, null, (int) config('media.avif_quality')));

                    if ($avif !== '') {
                        $avifPath = "{$directory}/w{$width}.avif";
                        $this->writeAtomically($disk, $avifPath, $avif);
                        $variantsSize += strlen($avif);
                    }
                }

                $variants[] = ['width' => $width, 'height' => $height, 'webp' => $webpPath, 'avif' => $avifPath];

                if ($resized !== $source) {
                    imagedestroy($resized);
                }
            }

            imagedestroy($source);
        }

        return ['path' => $originalPath, 'variants' => $variants, 'variants_size' => $variantsSize];
    }

    /**
     * Configured widths smaller than the source, plus the source width itself
     * (capped at the largest configured width). Never upscales.
     *
     * @return array<int, int>
     */
    public function variantWidths(int $sourceWidth): array
    {
        $configured = array_map('intval', (array) config('media.variant_widths'));
        $widths = array_filter($configured, fn (int $width) => $width < $sourceWidth);
        $widths[] = $configured === [] ? $sourceWidth : min($sourceWidth, max($configured));

        $widths = array_values(array_unique($widths));
        sort($widths);

        return $widths;
    }

    protected function encode(callable $encoder): string
    {
        ob_start();
        $encoder();

        return (string) ob_get_clean();
    }

    protected function writeAtomically(Filesystem $disk, string $path, string $contents): void
    {
        $temporaryPath = dirname($path).'/.tmp-'.Str::random(16);

        if (! $disk->put($temporaryPath, $contents)) {
            throw new \RuntimeException("Could not write [{$temporaryPath}].");
        }

        if ($disk->exists($path)) {
            $disk->delete($path);
        }

        if (! $disk->move($temporaryPath, $path)) {
            $disk->delete($temporaryPath);

            throw new \RuntimeException("Could not move image into [{$path}].");
        }
    }
}
