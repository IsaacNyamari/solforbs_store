<?php

namespace App\Services\Assistant;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Finds active catalogue products for the shopping assistant from structured
 * criteria (keywords, brand, category, price range). Results always come from
 * the database, so prices and availability shown in the chat are real.
 */
class ProductFinder
{
    public const LIMIT = 6;

    private const CANDIDATES = 60;

    /**
     * @param  array{keywords?: array<int, string>, brand?: ?string, category?: ?string, min_price?: int|float|null, max_price?: int|float|null, sort?: ?string}  $criteria
     * @return Collection<int, Product>
     */
    public function find(array $criteria): Collection
    {
        $keywords = $this->cleanKeywords($criteria['keywords'] ?? []);
        $brand = $this->cleanTerm($criteria['brand'] ?? null);
        $category = $this->cleanTerm($criteria['category'] ?? null);

        // A keyword that is a brand name ("samsung") becomes a brand filter, so
        // relaxing the search can never return "any Samsung product" for "samsung phone".
        $brandKeywords = Brand::query()
            ->whereIn(DB::raw('LOWER(name)'), array_map('mb_strtolower', $keywords))
            ->pluck('name');

        if ($brandKeywords->isNotEmpty()) {
            $keywords = array_values(array_filter($keywords, fn (string $keyword) => ! $brandKeywords->contains(fn (string $name) => strcasecmp($name, $keyword) === 0)));
            $brand ??= $this->cleanTerm($brandKeywords->first());
        }

        // Strictest first: every keyword must match; then any one of several
        // product words; then the same without the category guess.
        $attempts = [[$keywords, true, $category]];

        if (count($keywords) >= 2) {
            $attempts[] = [$keywords, false, $category];
        }

        if ($category !== null) {
            $attempts[] = [$keywords, true, null];

            if (count($keywords) >= 2) {
                $attempts[] = [$keywords, false, null];
            }
        }

        foreach ($attempts as [$terms, $matchAll, $categoryFilter]) {
            if ($terms === [] && $brand === null && $categoryFilter === null) {
                continue;
            }

            $candidates = $this->query($terms, $matchAll, $brand, $categoryFilter, $criteria)->limit(self::CANDIDATES)->get();

            if ($candidates->isNotEmpty()) {
                return $this->rank($candidates, $terms, $criteria['sort'] ?? null)->take(self::LIMIT)->values();
            }
        }

        return collect();
    }

    /**
     * @param  array<int, string>  $keywords
     * @param  array<string, mixed>  $criteria
     * @return Builder<Product>
     */
    protected function query(array $keywords, bool $matchAll, ?string $brand, ?string $category, array $criteria): Builder
    {
        return Product::query()
            ->active()
            ->with('brand')
            ->when($keywords !== [], function (Builder $query) use ($keywords, $matchAll): void {
                $query->where(function (Builder $query) use ($keywords, $matchAll): void {
                    foreach ($keywords as $keyword) {
                        $clause = fn (Builder $q) => $q
                            ->where('name', 'like', '%'.$keyword.'%')
                            ->orWhere('sku', $keyword)
                            ->orWhereHas('brand', fn (Builder $b) => $b->where('name', 'like', '%'.$keyword.'%'));

                        $matchAll ? $query->where($clause) : $query->orWhere($clause);
                    }
                });
            })
            ->when($brand !== null, fn (Builder $query) => $query->whereHas('brand', fn (Builder $b) => $b->where('name', 'like', '%'.$brand.'%')))
            ->when($category !== null, fn (Builder $query) => $query->whereHas('categories', fn (Builder $c) => $c->where('categories.name', 'like', '%'.$category.'%')))
            ->when(is_numeric($criteria['min_price'] ?? null) && $criteria['min_price'] > 0, fn (Builder $query) => $query->where('price', '>=', (float) $criteria['min_price']))
            ->when(is_numeric($criteria['max_price'] ?? null) && $criteria['max_price'] > 0, fn (Builder $query) => $query->where('price', '<=', (float) $criteria['max_price']));
    }

    /**
     * Ranks by how many keywords appear in the product name (in-stock first),
     * unless a price sort was asked for.
     *
     * @param  Collection<int, Product>  $products
     * @param  array<int, string>  $keywords
     * @return Collection<int, Product>
     */
    protected function rank(Collection $products, array $keywords, ?string $sort): Collection
    {
        if ($sort === 'price_asc') {
            return $products->sortBy(fn (Product $product) => (float) $product->price);
        }

        if ($sort === 'price_desc') {
            return $products->sortByDesc(fn (Product $product) => (float) $product->price);
        }

        return $products->sortByDesc(function (Product $product) use ($keywords): float {
            $name = mb_strtolower($product->name);
            $matches = collect($keywords)->filter(fn (string $keyword) => str_contains($name, mb_strtolower($keyword)))->count();

            return $matches * 10 + ($product->isInStock() ? 1 : 0) - mb_strlen($name) / 1000;
        });
    }

    /**
     * @return array<int, string>
     */
    public function cleanKeywords(mixed $keywords): array
    {
        return collect(is_array($keywords) ? $keywords : [])
            ->map(fn ($keyword) => $this->cleanTerm(is_string($keyword) ? $keyword : null))
            ->filter(fn (?string $keyword) => $keyword !== null && mb_strlen($keyword) >= 2)
            ->unique()
            ->take(5)
            ->values()
            ->all();
    }

    /**
     * Trims a search term and strips LIKE wildcard/escape characters so a
     * term can never widen into "match everything".
     */
    protected function cleanTerm(?string $term): ?string
    {
        $term = str_replace(['%', '_', '\\'], ' ', (string) $term);
        $term = trim(mb_substr(preg_replace('/\s+/u', ' ', $term) ?? '', 0, 40));

        return $term !== '' ? $term : null;
    }
}
