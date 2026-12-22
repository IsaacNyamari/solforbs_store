<?php

namespace App\Console\Commands;

use App\Services\Media\MediaMigration;
use Illuminate\Console\Command;

class ImagesRetryFailed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:images-retry-failed
        {--include-permanent : Also retry images that failed permanently (e.g. 404, not an image)}
        {--sync : Download in this process instead of queueing jobs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset failed product image downloads and queue them again';

    public function handle(MediaMigration $migration): int
    {
        if ($migration->isPaused()) {
            $this->warn('Image migration is paused (resume it from the admin Image Migration page).');

            return self::FAILURE;
        }

        $count = $migration->retryFailed((bool) $this->option('include-permanent'), (bool) $this->option('sync'));

        $this->info("Queued {$count} images (failed images reset to pending, plus any other pending ones).");

        return self::SUCCESS;
    }
}
