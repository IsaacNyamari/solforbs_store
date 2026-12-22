<?php

namespace App\Console\Commands;

use App\Models\MediaAsset;
use App\Services\Media\MediaMigration;
use App\Services\Media\ProductImageLinker;
use Illuminate\Console\Command;

class ImagesMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:images-migrate
        {--dry-run : Report what would be registered and queued without changing anything}
        {--batch=100 : Number of images queued per batch}
        {--limit= : Maximum number of images to queue in this run}
        {--product=* : Only migrate the images of these product IDs}
        {--sync : Download in this process instead of queueing jobs (slow; for small batches or no queue worker)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download externally hosted product images to local storage (resumable, idempotent)';

    public function handle(MediaMigration $migration, ProductImageLinker $linker): int
    {
        $limit = $this->option('limit') !== null ? max(1, (int) $this->option('limit')) : null;
        $batchSize = max(1, (int) $this->option('batch'));
        $productIds = $this->option('product') !== [] ? array_map('intval', (array) $this->option('product')) : null;

        if ($this->option('dry-run')) {
            $unlinked = $linker->unlinkedCounts();
            $queueable = $migration->queueableIds($limit, $productIds);

            $this->info('Dry run — nothing was changed.');
            $this->line("Product rows to link: {$unlinked['products']}; gallery rows to link: {$unlinked['images']} (new URLs become pending downloads).");
            $this->line("Already-registered images that would be queued now: {$queueable->count()}.");

            MediaAsset::query()->whereIn('id', $queueable->take(5))->get()->each(
                fn (MediaAsset $asset) => $this->line("  - #{$asset->id} {$asset->source_url}")
            );

            return self::SUCCESS;
        }

        if ($migration->isPaused()) {
            $this->warn('Image migration is paused (resume it from the admin Image Migration page).');

            return self::FAILURE;
        }

        $sync = (bool) $this->option('sync');
        $bar = null;

        $count = $migration->run($limit, $batchSize, $productIds, $sync, function (int $done, int $total) use (&$bar): void {
            $bar ??= $this->output->createProgressBar($total);
            $bar->setProgress($done);
        });

        $bar?->finish();
        $this->newLine();

        $this->info($sync
            ? "Processed {$count} images. Run `php artisan products:images-audit` for the results."
            : "Queued {$count} images on the [".config('media.queue').'] queue. Make sure a queue worker is running.');

        return self::SUCCESS;
    }
}
