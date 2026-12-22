<?php

namespace App\Services\Media;

/**
 * A remote image that passed every validation step and is safe to store.
 */
final class DownloadedImage
{
    public function __construct(
        public readonly string $contents,
        public readonly string $mimeType,
        public readonly string $extension,
        public readonly int $width,
        public readonly int $height,
    ) {}

    public function size(): int
    {
        return strlen($this->contents);
    }

    public function checksum(): string
    {
        return hash('sha256', $this->contents);
    }
}
