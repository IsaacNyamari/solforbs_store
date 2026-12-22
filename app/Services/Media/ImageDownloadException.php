<?php

namespace App\Services\Media;

use RuntimeException;

/**
 * A failed image download. Permanent failures (bad URL, blocked destination,
 * not an image, 404...) are never retried; transient ones (timeouts, 5xx,
 * 429) are retried with backoff up to media.max_attempts.
 */
class ImageDownloadException extends RuntimeException
{
    public function __construct(string $message, public readonly bool $permanent = true)
    {
        parent::__construct($message);
    }

    public static function permanent(string $message): self
    {
        return new self($message, true);
    }

    public static function transient(string $message): self
    {
        return new self($message, false);
    }
}
