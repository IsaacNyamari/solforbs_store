<?php

namespace App\Models;

use Database\Factories\MediaAssetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * A locally stored copy of an externally hosted product image, keyed by its
 * original source URL so the same remote file is only ever downloaded once
 * no matter how many products/gallery rows reference it.
 *
 * @property array<int, array{width: int, height: int, webp: string, avif?: string|null}>|null $variants
 */
#[Fillable([
    'source_url',
    'source_url_hash',
    'source_host',
    'status',
    'permanent_failure',
    'attempts',
    'path',
    'variants',
    'mime_type',
    'width',
    'height',
    'size_bytes',
    'variants_size_bytes',
    'checksum',
    'error',
    'last_attempted_at',
    'downloaded_at',
    'verified_at',
])]
class MediaAsset extends Model
{
    /** @use HasFactory<MediaAssetFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const STATUS_MISSING = 'missing';

    /**
     * Images uploaded by an admin have no remote source; their "source URL" is
     * this scheme plus the file's checksum, and their host is UPLOAD_HOST.
     */
    public const UPLOAD_SCHEME = 'upload://';

    public const UPLOAD_HOST = 'uploaded';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permanent_failure' => 'boolean',
            'variants' => 'array',
            'last_attempted_at' => 'datetime',
            'downloaded_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public static function hashUrl(string $url): string
    {
        return hash('sha256', trim($url));
    }

    public static function findOrCreateForUrl(string $url): self
    {
        $url = trim($url);

        return static::query()->firstOrCreate(
            ['source_url_hash' => static::hashUrl($url)],
            [
                'source_url' => $url,
                'source_host' => parse_url($url, PHP_URL_HOST) ?: null,
                'status' => self::STATUS_PENDING,
            ],
        );
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'image_asset_id');
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * True only once the file has been downloaded and verified, and local
     * delivery is switched on; until then callers fall back to the source URL.
     */
    public function isAvailable(): bool
    {
        return config('media.use_local_images')
            && $this->status === self::STATUS_COMPLETED
            && filled($this->path);
    }

    /**
     * The best local URL for the requested display width: the smallest WebP
     * variant at least that wide, else the largest variant, else the original.
     */
    public function url(?int $width = null): string
    {
        $variants = collect($this->variants ?? [])->sortBy('width')->values();

        if ($variants->isEmpty()) {
            return $this->diskUrl((string) $this->path);
        }

        $variant = $width !== null
            ? ($variants->first(fn (array $variant) => $variant['width'] >= $width) ?? $variants->last())
            : $variants->last();

        return $this->diskUrl($variant['webp']);
    }

    /**
     * Public URL of the stored original file.
     */
    public function originalUrl(): string
    {
        return $this->diskUrl((string) $this->path);
    }

    public function srcset(): ?string
    {
        if (empty($this->variants)) {
            return null;
        }

        return collect($this->variants)
            ->sortBy('width')
            ->map(fn (array $variant) => $this->diskUrl($variant['webp']).' '.$variant['width'].'w')
            ->implode(', ');
    }

    /**
     * Dimensions of the variant served for the given width, used for the
     * width/height attributes that prevent layout shift.
     *
     * @return array{width: int|null, height: int|null}
     */
    public function dimensions(?int $width = null): array
    {
        $variants = collect($this->variants ?? [])->sortBy('width')->values();
        $variant = $width !== null
            ? ($variants->first(fn (array $variant) => $variant['width'] >= $width) ?? $variants->last())
            : $variants->last();

        return [
            'width' => $variant['width'] ?? $this->width,
            'height' => $variant['height'] ?? $this->height,
        ];
    }

    /**
     * Every stored file path for this asset (original plus generated variants).
     *
     * @return array<int, string>
     */
    public function storedPaths(): array
    {
        return collect($this->variants ?? [])
            ->flatMap(fn (array $variant) => [$variant['webp'], $variant['avif'] ?? null])
            ->push($this->path)
            ->filter()
            ->values()
            ->all();
    }

    public function directory(): string
    {
        $hash = $this->source_url_hash;

        return trim((string) config('media.directory'), '/').'/'.substr($hash, 0, 2).'/'.substr($hash, 2, 2).'/'.$hash;
    }

    /**
     * @param  Builder<MediaAsset>  $query
     * @return Builder<MediaAsset>
     */
    public function scopeQueueable(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->where('status', self::STATUS_PENDING)
                ->orWhere('status', self::STATUS_MISSING)
                ->orWhere(fn (Builder $query) => $query
                    ->where('status', self::STATUS_PROCESSING)
                    ->where('last_attempted_at', '<', now()->subMinutes((int) config('media.stale_processing_minutes'))));
        });
    }

    protected function diskUrl(string $path): string
    {
        return Storage::disk(config('media.disk'))->url($path);
    }
}
