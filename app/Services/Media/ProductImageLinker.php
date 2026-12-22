<?php

namespace App\Services\Media;

use App\Models\MediaAsset;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Discovers every external image URL in the catalogue (products.image_url and
 * product_images.url), registers one MediaAsset per distinct URL and links the
 * rows to it. The original URL columns are never modified, so the source
 * stays available for fallback and retries. Safe to run any number of times.
 */
class ProductImageLinker
{
    private const CHUNK = 500;

    /**
     * @return array{products: int, images: int}
     */
    public function unlinkedCounts(): array
    {
        return [
            'products' => $this->unlinkedProducts()->count(),
            'images' => $this->unlinkedImages()->count() + $this->unlinkedCategories()->count(),
        ];
    }

    /**
     * @param  array<int, int>|null  $productIds  Limit linking to these products.
     * @return int Rows linked.
     */
    public function link(?array $productIds = null): int
    {
        $linked = 0;

        $this->unlinkedProducts()
            ->when($productIds !== null, fn (Builder $query) => $query->whereIn('id', $productIds))
            ->select(['id', 'image_url'])
            ->chunkById(self::CHUNK, function (Collection $rows) use (&$linked): void {
                $linked += $this->linkRows('products', 'image_asset_id', 'image_url', $rows);
            });

        $this->unlinkedImages()
            ->when($productIds !== null, fn (Builder $query) => $query->whereIn('product_id', $productIds))
            ->select(['id', 'url'])
            ->chunkById(self::CHUNK, function (Collection $rows) use (&$linked): void {
                $linked += $this->linkRows('product_images', 'media_asset_id', 'url', $rows);
            });

        if ($productIds === null) {
            $this->unlinkedCategories()
                ->select(['id', 'image_url'])
                ->chunkById(self::CHUNK, function (Collection $rows) use (&$linked): void {
                    $linked += $this->linkRows('categories', 'image_asset_id', 'image_url', $rows);
                });
        }

        return $linked;
    }

    /**
     * Asset ids used by the given products (main and gallery images).
     *
     * @param  array<int, int>  $productIds
     * @return Collection<int, int>
     */
    public function assetIdsForProducts(array $productIds): Collection
    {
        return DB::table('products')->whereIn('id', $productIds)->whereNotNull('image_asset_id')->pluck('image_asset_id')
            ->merge(DB::table('product_images')->whereIn('product_id', $productIds)->whereNotNull('media_asset_id')->pluck('media_asset_id'))
            ->unique()
            ->values();
    }

    protected function unlinkedProducts(): Builder
    {
        return DB::table('products')->whereNull('image_asset_id')->whereNotNull('image_url')->where('image_url', '!=', '');
    }

    protected function unlinkedImages(): Builder
    {
        return DB::table('product_images')->whereNull('media_asset_id')->whereNotNull('url')->where('url', '!=', '');
    }

    protected function unlinkedCategories(): Builder
    {
        return DB::table('categories')->whereNull('image_asset_id')->whereNotNull('image_url')->where('image_url', '!=', '');
    }

    /**
     * @param  Collection<int, \stdClass>  $rows
     */
    protected function linkRows(string $table, string $foreignKey, string $urlColumn, Collection $rows): int
    {
        $assetIds = $this->registerUrls($rows->pluck($urlColumn));

        $rows->groupBy(fn (\stdClass $row): int => $assetIds[MediaAsset::hashUrl($row->{$urlColumn})] ?? 0)
            ->each(function (Collection $group, int $assetId) use ($table, $foreignKey): void {
                if ($assetId > 0) {
                    DB::table($table)->whereIn('id', $group->pluck('id'))->update([$foreignKey => $assetId]);
                }
            });

        return $rows->count();
    }

    /**
     * @param  Collection<int, string>  $urls
     * @return array<string, int> asset id keyed by URL hash
     */
    protected function registerUrls(Collection $urls): array
    {
        $now = now();
        $records = $urls->map(fn (string $url) => trim($url))
            ->filter()
            ->unique()
            ->map(fn (string $url) => [
                'source_url' => $url,
                'source_url_hash' => MediaAsset::hashUrl($url),
                'source_host' => parse_url($url, PHP_URL_HOST) ?: null,
                'status' => MediaAsset::STATUS_PENDING,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->values();

        DB::table('media_assets')->insertOrIgnore($records->all());

        return MediaAsset::query()->whereIn('source_url_hash', $records->pluck('source_url_hash'))->pluck('id', 'source_url_hash')->all();
    }
}
