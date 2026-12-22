<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Support\Shipping;
use Illuminate\Support\Facades\Cache;

/**
 * Builds the XML sitemap files once and keeps them in the cache, so serving
 * /sitemap.xml never queries the catalogue. Regenerated hourly by the
 * scheduler, on demand from Admin → Settings → SEO, or with
 * `php artisan sitemap:generate`. A part missing from the cache is built on
 * the fly, so the sitemap is always available.
 */
class SitemapGenerator
{
    public const PRODUCTS_PER_SITEMAP = 1000;

    public const LAST_GENERATED_SETTING = 'sitemap_last_generated';

    public const SUMMARY_SETTING = 'sitemap_summary';

    private const CACHE_PREFIX = 'sitemap:';

    /**
     * Rebuilds every sitemap file and records what was generated.
     *
     * @return array<string, array{url: string, urls: int}>
     */
    public function generate(): array
    {
        $previousChunks = (int) (Cache::get(self::CACHE_PREFIX.'product-chunks') ?? 0);
        $chunks = $this->productChunkCount();

        $summary = [
            'index' => $this->store('index', $this->renderIndex($chunks), route('sitemap.index'), 3 + $chunks),
        ];

        foreach (['static', 'categories', 'brands'] as $part) {
            [$xml, $count] = $this->{'render'.ucfirst($part)}();
            $summary[$part] = $this->store($part, $xml, route('sitemap.'.$part), $count);
        }

        for ($chunk = 1; $chunk <= $chunks; $chunk++) {
            [$xml, $count] = $this->renderProducts($chunk);
            $summary["products-{$chunk}"] = $this->store("products:{$chunk}", $xml, route('sitemap.products', $chunk), $count);
        }

        for ($stale = $chunks + 1; $stale <= $previousChunks; $stale++) {
            Cache::forget(self::CACHE_PREFIX."products:{$stale}");
        }

        Cache::forever(self::CACHE_PREFIX.'product-chunks', $chunks);
        Setting::set(self::LAST_GENERATED_SETTING, now()->toIso8601String());
        Setting::set(self::SUMMARY_SETTING, (string) json_encode($summary));

        return $summary;
    }

    public function index(): string
    {
        return Cache::get(self::CACHE_PREFIX.'index') ?? $this->renderIndex($this->productChunkCount());
    }

    public function static(): string
    {
        return Cache::get(self::CACHE_PREFIX.'static') ?? $this->renderStatic()[0];
    }

    public function categories(): string
    {
        return Cache::get(self::CACHE_PREFIX.'categories') ?? $this->renderCategories()[0];
    }

    public function brands(): string
    {
        return Cache::get(self::CACHE_PREFIX.'brands') ?? $this->renderBrands()[0];
    }

    public function products(int $chunk): ?string
    {
        if ($chunk < 1 || $chunk > $this->productChunkCount()) {
            return null;
        }

        return Cache::get(self::CACHE_PREFIX."products:{$chunk}") ?? $this->renderProducts($chunk)[0];
    }

    /**
     * @return array<string, array{url: string, urls: int}>
     */
    public function lastSummary(): array
    {
        return json_decode((string) Setting::get(self::SUMMARY_SETTING, '[]'), true) ?: [];
    }

    public function productChunkCount(): int
    {
        return (int) max(1, ceil(Product::query()->active()->count() / self::PRODUCTS_PER_SITEMAP));
    }

    protected function renderIndex(int $chunks): string
    {
        return view('sitemap.index', [
            'staticUrl' => route('sitemap.static'),
            'categoriesUrl' => route('sitemap.categories'),
            'brandsUrl' => route('sitemap.brands'),
            'productChunks' => $chunks,
        ])->render();
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function renderStatic(): array
    {
        $serviceAreaSlugs = collect(Shipping::serviceAreas())
            ->filter(fn (array $area) => filled($area['intro'] ?? null))
            ->keys();

        return [view('sitemap.static', ['serviceAreaSlugs' => $serviceAreaSlugs])->render(), 7 + $serviceAreaSlugs->count()];
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function renderCategories(): array
    {
        $categories = Category::query()
            ->whereHas('allProducts', fn ($query) => $query->active())
            ->orderBy('id')
            ->get(['slug', 'updated_at']);

        return [view('sitemap.categories', ['categories' => $categories])->render(), $categories->count()];
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function renderBrands(): array
    {
        $brands = Brand::query()
            ->whereHas('products', fn ($query) => $query->active())
            ->orderBy('id')
            ->get(['slug', 'updated_at']);

        return [view('sitemap.brands', ['brands' => $brands])->render(), $brands->count()];
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function renderProducts(int $chunk): array
    {
        $products = Product::query()
            ->active()
            ->orderBy('id')
            ->skip(($chunk - 1) * self::PRODUCTS_PER_SITEMAP)
            ->take(self::PRODUCTS_PER_SITEMAP)
            ->get(['id', 'slug', 'updated_at', 'image_url', 'image_asset_id']);

        return [view('sitemap.products', ['products' => $products])->render(), $products->count()];
    }

    /**
     * @return array{url: string, urls: int}
     */
    protected function store(string $key, string $xml, string $url, int $urlCount): array
    {
        Cache::forever(self::CACHE_PREFIX.$key, $xml);

        return ['url' => $url, 'urls' => $urlCount];
    }
}
