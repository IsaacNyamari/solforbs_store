<?php

namespace App\Services\Media;

use App\Jobs\DownloadMediaAsset;
use App\Models\MediaAsset;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Orchestrates the product image migration: queueing work in batches,
 * pause/resume, retrying failures and progress statistics. Shared by the
 * Artisan commands and the admin dashboard.
 */
class MediaMigration
{
    public const PAUSED_SETTING = 'media_migration_paused';

    public const LAST_RUN_SETTING = 'media_migration_last_run';

    public function __construct(protected ProductImageLinker $linker, protected MediaAssetProcessor $processor) {}

    public function isPaused(): bool
    {
        return Setting::get(self::PAUSED_SETTING) === '1';
    }

    public function pause(): void
    {
        Setting::set(self::PAUSED_SETTING, '1');
    }

    public function resume(): void
    {
        Setting::set(self::PAUSED_SETTING, '0');
    }

    /**
     * Registers/links newly discovered image URLs and queues (or processes
     * synchronously) up to $limit queueable assets in batches of $batchSize.
     *
     * @param  array<int, int>|null  $productIds
     * @param  (callable(int $done, int $total): void)|null  $progress
     * @return int Number of assets queued/processed.
     */
    public function run(?int $limit = null, int $batchSize = 100, ?array $productIds = null, bool $sync = false, ?callable $progress = null): int
    {
        $this->linker->link($productIds);

        $ids = $this->queueableIds($limit, $productIds);
        $done = 0;

        foreach ($ids->chunk(max(1, $batchSize)) as $batch) {
            foreach ($batch as $assetId) {
                if ($sync) {
                    $asset = MediaAsset::query()->find($assetId);

                    if ($asset) {
                        $this->processor->process($asset);
                    }
                } else {
                    DownloadMediaAsset::dispatch($assetId);
                }

                $done++;
            }

            if ($progress) {
                $progress($done, $ids->count());
            }
        }

        Setting::set(self::LAST_RUN_SETTING, now()->toIso8601String());

        return $done;
    }

    /**
     * @param  array<int, int>|null  $productIds
     * @return Collection<int, int>
     */
    public function queueableIds(?int $limit = null, ?array $productIds = null): Collection
    {
        return MediaAsset::query()
            ->queueable()
            ->when($productIds !== null, fn ($query) => $query->whereIn('id', $this->linker->assetIdsForProducts($productIds)))
            ->orderBy('id')
            ->when($limit !== null, fn ($query) => $query->limit($limit))
            ->pluck('id');
    }

    /**
     * Resets failed assets to pending and queues them again.
     */
    public function retryFailed(bool $includePermanent = false, bool $sync = false, ?int $limit = null): int
    {
        MediaAsset::query()
            ->where('status', MediaAsset::STATUS_FAILED)
            ->when(! $includePermanent, fn ($query) => $query->where('permanent_failure', false))
            ->update(['status' => MediaAsset::STATUS_PENDING, 'attempts' => 0, 'error' => null, 'permanent_failure' => false]);

        return $this->run(limit: $limit, sync: $sync);
    }

    /**
     * Confirms every completed asset's files still exist on disk (and,
     * optionally, that the original matches its checksum). Broken assets are
     * flagged "missing" so the storefront falls back to the source URL and the
     * next migration run downloads them again.
     *
     * @return array{checked: int, missing: int}
     */
    public function verify(bool $checksums = false): array
    {
        $disk = Storage::disk(config('media.disk'));
        $checked = 0;
        $missing = 0;

        MediaAsset::query()->where('status', MediaAsset::STATUS_COMPLETED)->chunkById(500, function (Collection $assets) use ($disk, $checksums, &$checked, &$missing): void {
            foreach ($assets as $asset) {
                $checked++;
                $intact = collect($asset->storedPaths())->every(fn (string $path) => $disk->exists($path));

                if ($intact && $checksums) {
                    $intact = hash('sha256', (string) $disk->get($asset->path)) === $asset->checksum;
                }

                if ($intact) {
                    $asset->forceFill(['verified_at' => now()])->save();
                } else {
                    $missing++;
                    $asset->forceFill(['status' => MediaAsset::STATUS_MISSING, 'error' => 'Local file missing or corrupted; will be downloaded again.'])->save();
                }
            }
        });

        return ['checked' => $checked, 'missing' => $missing];
    }

    /**
     * @return array{total: int, pending: int, processing: int, completed: int, failed: int, permanent_failures: int, missing: int, storage_bytes: int, progress: float, unlinked_products: int, unlinked_images: int}
     */
    public function stats(): array
    {
        $counts = MediaAsset::query()->select('status', DB::raw('count(*) as aggregate'))->groupBy('status')->pluck('aggregate', 'status');
        $total = (int) $counts->sum();
        $completed = (int) ($counts[MediaAsset::STATUS_COMPLETED] ?? 0);
        $unlinked = $this->linker->unlinkedCounts();

        return [
            'total' => $total,
            'pending' => (int) ($counts[MediaAsset::STATUS_PENDING] ?? 0),
            'processing' => (int) ($counts[MediaAsset::STATUS_PROCESSING] ?? 0),
            'completed' => $completed,
            'failed' => (int) ($counts[MediaAsset::STATUS_FAILED] ?? 0),
            'permanent_failures' => MediaAsset::query()->where('status', MediaAsset::STATUS_FAILED)->where('permanent_failure', true)->count(),
            'missing' => (int) ($counts[MediaAsset::STATUS_MISSING] ?? 0),
            'storage_bytes' => (int) MediaAsset::query()->sum(DB::raw('COALESCE(size_bytes, 0) + COALESCE(variants_size_bytes, 0)')),
            'progress' => $total > 0 ? round($completed / $total * 100, 1) : 0.0,
            'unlinked_products' => $unlinked['products'],
            'unlinked_images' => $unlinked['images'],
        ];
    }

    /**
     * Source hosts with image counts, flagging hosts not listed as trusted for a rights review.
     *
     * @return array<int, array{host: string, images: int, trusted: bool}>
     */
    public function sourceHosts(): array
    {
        $trusted = array_map(fn (mixed $host): string => strtolower(trim((string) $host)), (array) config('media.trusted_source_hosts'));

        return MediaAsset::query()
            ->select('source_host', DB::raw('count(*) as aggregate'))
            ->groupBy('source_host')
            ->orderByDesc('aggregate')
            ->get()
            ->map(/** @return array{host: string, images: int, trusted: bool} */ function (MediaAsset $row) use ($trusted): array {
                $host = strtolower((string) $row->source_host);
                $isTrusted = $host === MediaAsset::UPLOAD_HOST;

                foreach ($trusted as $trustedHost) {
                    $isTrusted = $isTrusted || ($host !== '' && ($host === $trustedHost || str_ends_with($host, '.'.$trustedHost)));
                }

                return [
                    'host' => match ($host) {
                        '' => '(invalid URL)',
                        MediaAsset::UPLOAD_HOST => '(uploaded in admin)',
                        default => $host,
                    },
                    'images' => (int) $row->getAttribute('aggregate'),
                    'trusted' => $isTrusted,
                ];
            })
            ->values()
            ->all();
    }
}
