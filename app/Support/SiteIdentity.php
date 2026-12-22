<?php

namespace App\Support;

use App\Models\Setting;
use App\Services\Media\ImageDownloadException;
use App\Services\Media\RemoteImageDownloader;
use GdImage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * The store's uploaded logo and site icon (favicon), set in Admin → Settings → General.
 * Uploads are validated like product images, re-encoded as PNG with GD (which
 * strips anything that is not pixels) and stored on the media disk under
 * branding/ with a content hash in the file name, so browsers never keep a
 * stale copy. Without an upload the views fall back to the text/letter mark.
 */
class SiteIdentity
{
    public const LOGO_SETTING = 'branding_logo_path';

    public const ICON_SETTING = 'branding_icon_hash';

    /**
     * Square PNG sizes generated for the site icon: browser tab, Apple touch icon and Android/PWA.
     */
    public const ICON_SIZES = [32, 180, 192, 512];

    private const CACHE_KEY = 'settings:branding';

    private const LOGO_MAX_WIDTH = 800;

    private const LOGO_MAX_HEIGHT = 200;

    private const ICON_MIN_SIZE = 48;

    public function __construct(protected RemoteImageDownloader $images) {}

    public static function logoUrl(): ?string
    {
        $path = self::settings()['logo'];

        return $path !== null ? Storage::disk(self::disk())->url($path) : null;
    }

    public static function iconUrl(int $size = 512): ?string
    {
        $hash = self::settings()['icon'];

        if ($hash === null || ! in_array($size, self::ICON_SIZES, true)) {
            return null;
        }

        return Storage::disk(self::disk())->url(self::iconPath($hash, $size));
    }

    /**
     * Absolute path of the stored logo, for documents rendered on the server (PDF, Excel).
     */
    public static function logoFile(): ?string
    {
        $path = self::settings()['logo'];

        return $path !== null && Storage::disk(self::disk())->exists($path) ? Storage::disk(self::disk())->path($path) : null;
    }

    public static function iconFile(int $size = 512): ?string
    {
        $hash = self::settings()['icon'];

        if ($hash === null || ! in_array($size, self::ICON_SIZES, true) || ! Storage::disk(self::disk())->exists(self::iconPath($hash, $size))) {
            return null;
        }

        return Storage::disk(self::disk())->path(self::iconPath($hash, $size));
    }

    /**
     * @throws ImageDownloadException when the file is not a usable image
     */
    public function saveLogo(string $contents): void
    {
        $image = $this->decode($contents);
        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = min(1, self::LOGO_MAX_WIDTH / $width, self::LOGO_MAX_HEIGHT / $height);
        $resized = $this->resize($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));

        $png = $this->encodePng($resized);
        $path = 'branding/logo-'.substr(hash('sha256', $png), 0, 16).'.png';
        Storage::disk(self::disk())->put($path, $png);

        $previous = self::settings()['logo'];
        $this->store(self::LOGO_SETTING, $path);

        if ($previous !== null && $previous !== $path) {
            Storage::disk(self::disk())->delete($previous);
        }
    }

    /**
     * @throws ImageDownloadException when the file is not a usable image
     */
    public function saveIcon(string $contents): void
    {
        $image = $this->decode($contents);

        if (min(imagesx($image), imagesy($image)) < self::ICON_MIN_SIZE) {
            throw ImageDownloadException::permanent('The site icon must be at least '.self::ICON_MIN_SIZE.'×'.self::ICON_MIN_SIZE.' pixels (512×512 recommended).');
        }

        $hash = substr(hash('sha256', $contents), 0, 16);

        foreach (self::ICON_SIZES as $size) {
            Storage::disk(self::disk())->put(self::iconPath($hash, $size), $this->encodePng($this->square($image, $size)));
        }

        $previous = self::settings()['icon'];
        $this->store(self::ICON_SETTING, $hash);

        if ($previous !== null && $previous !== $hash) {
            $this->deleteIconFiles($previous);
        }
    }

    public function removeLogo(): void
    {
        $previous = self::settings()['logo'];
        $this->store(self::LOGO_SETTING, null);

        if ($previous !== null) {
            Storage::disk(self::disk())->delete($previous);
        }
    }

    public function removeIcon(): void
    {
        $previous = self::settings()['icon'];
        $this->store(self::ICON_SETTING, null);

        if ($previous !== null) {
            $this->deleteIconFiles($previous);
        }
    }

    /**
     * @return array{logo: ?string, icon: ?string}
     */
    protected static function settings(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => [
            'logo' => Setting::get(self::LOGO_SETTING) ?: null,
            'icon' => Setting::get(self::ICON_SETTING) ?: null,
        ]);
    }

    protected static function disk(): string
    {
        return (string) config('media.disk');
    }

    protected static function iconPath(string $hash, int $size): string
    {
        return "branding/icon-{$hash}-{$size}.png";
    }

    protected function store(string $key, ?string $value): void
    {
        Setting::set($key, $value);
        Cache::forget(self::CACHE_KEY);
    }

    protected function deleteIconFiles(string $hash): void
    {
        Storage::disk(self::disk())->delete(array_map(fn (int $size) => self::iconPath($hash, $size), self::ICON_SIZES));
    }

    /**
     * @throws ImageDownloadException
     */
    protected function decode(string $contents): GdImage
    {
        $this->images->validate($contents);
        $image = @imagecreatefromstring($contents);

        if ($image === false) {
            throw ImageDownloadException::permanent('This image format could not be read. Upload a PNG, JPG or WebP file.');
        }

        imagepalettetotruecolor($image);

        return $image;
    }

    /**
     * @param  int<1, max>  $width
     * @param  int<1, max>  $height
     */
    protected function resize(GdImage $image, int $width, int $height): GdImage
    {
        if ($width === imagesx($image) && $height === imagesy($image)) {
            return $image;
        }

        $canvas = $this->transparentCanvas($width, $height);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        return $canvas;
    }

    /**
     * Fits the image inside a transparent square, centred, without cropping.
     *
     * @param  int<1, max>  $size
     */
    protected function square(GdImage $image, int $size): GdImage
    {
        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = $size / max($width, $height);
        [$targetWidth, $targetHeight] = [max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale))];

        $canvas = $this->transparentCanvas($size, $size);
        imagecopyresampled($canvas, $image, intdiv($size - $targetWidth, 2), intdiv($size - $targetHeight, 2), 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $canvas;
    }

    /**
     * @param  int<1, max>  $width
     * @param  int<1, max>  $height
     */
    protected function transparentCanvas(int $width, int $height): GdImage
    {
        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, (int) imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagealphablending($canvas, true);

        return $canvas;
    }

    protected function encodePng(GdImage $image): string
    {
        imagesavealpha($image, true);
        ob_start();
        imagepng($image, null, 9);

        return (string) ob_get_clean();
    }
}
