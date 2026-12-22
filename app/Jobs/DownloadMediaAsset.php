<?php

namespace App\Jobs;

use App\Models\MediaAsset;
use App\Services\Media\MediaAssetProcessor;
use App\Services\Media\MediaMigration;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Downloads a single product image. Unique per asset so the same image is
 * never queued twice; the processor's atomic claim additionally guarantees
 * only one worker handles it. Transient failures are released back onto the
 * queue with increasing backoff, bounded by media.max_attempts.
 */
class DownloadMediaAsset implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries;

    public int $timeout = 120;

    public int $uniqueFor = 3600;

    public function __construct(public int $mediaAssetId)
    {
        $this->tries = (int) config('media.max_attempts') + 1;
        $this->onQueue(config('media.queue'));
    }

    public function uniqueId(): string
    {
        return (string) $this->mediaAssetId;
    }

    public function handle(MediaAssetProcessor $processor, MediaMigration $migration): void
    {
        if ($migration->isPaused()) {
            $this->release(300);

            return;
        }

        $asset = MediaAsset::query()->find($this->mediaAssetId);

        if (! $asset) {
            return;
        }

        $status = $processor->process($asset);

        if ($status === MediaAsset::STATUS_PENDING) {
            $this->release($this->backoffSeconds($asset->attempts));
        }
    }

    protected function backoffSeconds(int $attempts): int
    {
        return min(3600, 60 * (2 ** max(0, $attempts - 1)));
    }
}
