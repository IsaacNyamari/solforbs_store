<?php

namespace App\Console\Commands;

use App\Models\MediaAsset;
use App\Services\Media\MediaMigration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class ImagesAudit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:images-audit
        {--verify : Check every downloaded image still exists on disk (missing ones are re-queued on the next migrate run)}
        {--checksums : With --verify, also re-hash each original file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Report product image migration readiness, progress, failures and image sources';

    public function handle(MediaMigration $migration): int
    {
        $this->checkReadiness();

        if ($this->option('verify')) {
            $result = $migration->verify((bool) $this->option('checksums'));
            $this->info("Verified {$result['checked']} downloaded images: {$result['missing']} missing or corrupted.");
        }

        $stats = $migration->stats();

        $this->newLine();
        $this->table(['Metric', 'Value'], [
            ['Distinct images registered', number_format($stats['total'])],
            ['Product rows not yet linked', number_format($stats['unlinked_products'])],
            ['Gallery rows not yet linked', number_format($stats['unlinked_images'])],
            ['Pending', number_format($stats['pending'])],
            ['Processing', number_format($stats['processing'])],
            ['Completed', number_format($stats['completed'])],
            ['Failed (retryable)', number_format($stats['failed'] - $stats['permanent_failures'])],
            ['Failed (permanent)', number_format($stats['permanent_failures'])],
            ['Missing local files', number_format($stats['missing'])],
            ['Storage used', Number::fileSize($stats['storage_bytes'], 1)],
            ['Progress', $stats['progress'].'%'],
            ['Paused', $migration->isPaused() ? 'yes' : 'no'],
        ]);

        $hosts = collect($migration->sourceHosts());

        if ($hosts->isNotEmpty()) {
            $this->newLine();
            $this->line('<comment>Image sources</comment> (untrusted hosts need an image-rights review before reuse):');
            $this->table(['Host', 'Images', 'Rights'], $hosts->map(fn (array $host) => [
                $host['host'], number_format($host['images']), $host['trusted'] ? 'trusted' : 'REVIEW',
            ])->all());
        }

        $failures = MediaAsset::query()->where('status', MediaAsset::STATUS_FAILED)->latest('last_attempted_at')->limit(10)->get();

        if ($failures->isNotEmpty()) {
            $this->newLine();
            $this->line('<comment>Recent failures</comment>');
            $this->table(['Asset', 'Attempts', 'Error', 'URL'], $failures->map(fn (MediaAsset $asset) => [
                $asset->id, $asset->attempts, $asset->error, Str::limit($asset->source_url, 70),
            ])->all());
        }

        return self::SUCCESS;
    }

    protected function checkReadiness(): void
    {
        $diskName = config('media.disk');
        $disk = Storage::disk($diskName);
        $probe = trim((string) config('media.directory'), '/').'/.write-test';

        try {
            $writable = $disk->put($probe, 'ok') && $disk->delete($probe);
        } catch (\Throwable) {
            $writable = false;
        }

        $writable
            ? $this->info("Storage disk [{$diskName}] is writable.")
            : $this->error("Storage disk [{$diskName}] is NOT writable — fix permissions before migrating.");

        if ($diskName === 'public' && ! file_exists(public_path('storage'))) {
            $this->warn('public/storage link is missing — run `php artisan storage:link` so local images are served.');
        }

        if (config('queue.default') === 'sync') {
            $this->warn('QUEUE_CONNECTION=sync: queued downloads would run inside the command. Use a real queue worker in production, or pass --sync deliberately.');
        }

        if (! function_exists('imagewebp')) {
            $this->warn('GD WebP support is missing — responsive WebP variants cannot be generated.');
        }

        if (! config('media.use_local_images')) {
            $this->warn('MEDIA_USE_LOCAL_IMAGES is off — the storefront keeps serving the external URLs.');
        }
    }
}
