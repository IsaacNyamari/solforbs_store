<?php

use App\Livewire\Concerns\AddsToCart;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Random\Engine\Mt19937;
use Random\Randomizer;

new #[Layout('layouts.shop')] #[Title('Products')] class extends Component {
    use AddsToCart;

    const PER_PAGE_STEP = 24;

    public ?Category $category = null;

    public ?Brand $brand = null;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'sort', history: true)]
    public string $sort = 'featured';

    #[Url(as: 'on_sale', history: true)]
    public bool $onSale = false;

    /**
     * Crawlable page number (?page=N). Infinite scroll continues from here for
     * visitors, while the rendered page links let search engines reach every product.
     */
    #[Url(as: 'page', except: 1)]
    public int $page = 1;

    public int $perPage = self::PER_PAGE_STEP;

    public int $feedSeed;

    public function mount(?Category $category = null, ?Brand $brand = null): void
    {
        $this->category = $category;
        $this->brand = $brand;
        $this->page = max(1, $this->page);

        if (!session()->has('products_feed_seed')) {
            session(['products_feed_seed' => random_int(1, 1_000_000)]);
        }

        $this->feedSeed = session('products_feed_seed');
    }

    public function updating($property): void
    {
        if (in_array($property, ['search', 'sort', 'onSale'], true)) {
            $this->perPage = self::PER_PAGE_STEP;
            $this->page = 1;
        }
    }

    public function loadMore(): void
    {
        $this->perPage += self::PER_PAGE_STEP;
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'sort', 'onSale', 'page');
        $this->perPage = self::PER_PAGE_STEP;
    }

    protected function baseQuery(): Builder
    {
        $term = trim($this->search);

        return Product::query()
            ->active()
            ->when($this->category, fn($query) => $query->whereHas('categories', fn($q) => $q->whereIn('categories.id', $this->category->descendantAndSelfIds())))
            ->when($this->brand, fn($query) => $query->where('brand_id', $this->brand->id))
            ->when($term !== '', fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', '%' . $term . '%')
                ->orWhere('sku', $term)
                ->orWhereHas('brand', fn($brandQuery) => $brandQuery->where('name', 'like', '%' . $term . '%'))))
            ->when($this->onSale, fn($query) => $query->where('on_sale', true));
    }

    /**
     * A deterministic shuffle of matching product IDs, seeded per browser session, so
     * the "Recommended" order differs between visitors but stays stable as one visitor
     * scrolls through it (no repeats or skips as `perPage` grows).
     *
     * @return array<int, int>
     */
    protected function seededOrderedIds(): array
    {
        $ids = $this->baseQuery()->pluck('id')->all();

        $randomizer = new Randomizer(new Mt19937($this->feedSeed));

        return $randomizer->shuffleArray($ids);
    }

    protected function listingTitle(): string
    {
        return match (true) {
            (bool) $this->category => $this->category->name,
            (bool) $this->brand => $this->brand->name . ' Products',
            $this->search !== '' => 'Search results for "' . $this->search . '"',
            default => 'All Products',
        };
    }

    protected function listingUrl(int $page = 1): string
    {
        $url = match (true) {
            (bool) $this->category => route('shop.category', $this->category->slug),
            (bool) $this->brand => route('shop.brand', $this->brand->slug),
            default => route('shop.index'),
        };

        return $page > 1 ? $url . '?page=' . $page : $url;
    }

    public function with(): array
    {
        $totalCount = $this->baseQuery()->count();
        $totalPages = (int) max(1, ceil($totalCount / self::PER_PAGE_STEP));

        abort_if($this->page > $totalPages, 404);

        $offset = ($this->page - 1) * self::PER_PAGE_STEP;

        if ($this->sort === 'featured' && $this->page === 1) {
            $pageIds = array_slice($this->seededOrderedIds(), 0, $this->perPage);
            $positions = array_flip($pageIds);

            $products = Product::query()->whereIn('id', $pageIds)->get()->sortBy(fn($product) => $positions[$product->id])->values();
        } else {
            // Deeper pages use a stable order so ?page=N always lists the same products.
            $products = $this->baseQuery()
                ->when($this->sort === 'featured', fn($query) => $query->orderByDesc('is_featured')->orderByDesc('id'))
                ->when($this->sort === 'price_asc', fn($query) => $query->orderBy('price')->orderBy('id'))
                ->when($this->sort === 'price_desc', fn($query) => $query->orderByDesc('price')->orderBy('id'))
                ->when($this->sort === 'rating', fn($query) => $query->orderByDesc('average_rating')->orderBy('id'))
                ->when($this->sort === 'latest', fn($query) => $query->orderByDesc('created_at')->orderByDesc('id'))
                ->skip($offset)
                ->take($this->perPage)
                ->get();
        }

        return [
            'products' => $products,
            'totalCount' => $totalCount,
            'totalPages' => $totalPages,
            'offset' => $offset,
            'hasMore' => $totalCount > $offset + $products->count(),
            'pageTitle' => $this->listingTitle(),
        ];
    }
};
?>

<div>
    @php
        $isSearch = trim($search) !== '';
        $listingName = $this->category?->name ?? $this->brand?->name;

        $categoryFallbackDescription = $this->category
            ? strtr(
                SiteContent::get(
                    'category_description_template',
                    'Shop {category} in Kenya. Genuine products, competitive prices, fast delivery and secure Paystack checkout at {store}.',
                ),
                ['{category}' => $this->category->name, '{store}' => config('app.name')],
            )
            : null;

        $brandIntro = $this->brand
            ? "Browse {$totalCount} " . $this->brand->name . ' ' . Str::plural('product', $totalCount) . ' available to buy online in Kenya at ' . config('app.name') . ', with prices in KES and delivery across Kenya.'
            : null;

        $seoDescription = match (true) {
            (bool) $this->category?->description => $this->category->description,
            (bool) $this->category => $categoryFallbackDescription,
            (bool) $this->brand => $brandIntro,
            default => SiteContent::get(
                'all_products_description',
                'Browse the full catalogue of genuine electronics, gadgets and accessories in Kenya with fast delivery and secure Paystack checkout.',
            ),
        };

        $seoTitle = match (true) {
            $isSearch => $pageTitle,
            (bool) $listingName && mb_strlen('Buy ' . $listingName . ' Online in Kenya') <= 50 => 'Buy ' . $listingName . ' Online in Kenya',
            (bool) $listingName => $pageTitle,
            default => 'Shop All Electronics & Gadgets Online in Kenya',
        };

        if ($page > 1) {
            $seoTitle .= ' - Page ' . $page;
        }

        $breadcrumbs = collect([['name' => 'Home', 'url' => route('home')]])
            ->when($this->category?->parent, fn ($crumbs) => $crumbs->push(['name' => $this->category->parent->name, 'url' => route('shop.category', $this->category->parent->slug)]))
            ->push(['name' => $isSearch ? 'Search' : $pageTitle, 'url' => $this->listingUrl()]);

        $subcategories = $this->category?->children ?? collect();
    @endphp

    {{-- Internal search results are kept out of the index; sort/filter variants canonicalise to the plain listing. --}}
    <x-seo.meta
        :title="$seoTitle"
        :description="$seoDescription"
        :canonical="$this->listingUrl($page)"
        :robots="$isSearch || ($totalCount === 0 && ! $onSale) ? 'noindex, follow' : null"
        :json-ld="$isSearch ? [] : [
            \App\Support\StructuredData::breadcrumbs($breadcrumbs->all()),
            \App\Support\StructuredData::itemList($products, $pageTitle, $offset + 1),
        ]" />

    <div class="mx-auto max-w-5xl px-4 py-6">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            @foreach ($breadcrumbs as $crumb)
                @if ($loop->last)
                    <span class="text-zinc-700" aria-current="page">{{ $crumb['name'] }}</span>
                @else
                    <a href="{{ $crumb['url'] }}" wire:navigate class="hover:text-teal-700">{{ $crumb['name'] }}</a>
                    <span class="mx-1">/</span>
                @endif
            @endforeach
        </nav>

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900">{{ $pageTitle }}</h1>
                <p class="text-sm text-zinc-500">
                    Showing {{ $products->count() }} of {{ $totalCount }} products
                    @if ($page > 1)
                        &middot; page {{ $page }} of {{ $totalPages }}
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <label for="listing-search" class="sr-only">Filter products</label>
                    <input id="listing-search" type="text" wire:model.live.debounce.400ms="search" placeholder="Filter by name or SKU..."
                        class="rounded-lg border border-zinc-300 py-2 pr-3 pl-9 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                    <flux:icon.magnifying-glass wire:loading.remove wire:target="search"
                        class="absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-zinc-400" />
                    <svg wire:loading wire:target="search"
                        class="absolute top-1/2 left-2.5 size-4 -translate-y-1/2 animate-spin text-teal-600"
                        viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>

                <label for="listing-sort" class="sr-only">Sort products</label>
                <select id="listing-sort" wire:model.live="sort"
                    class="rounded-lg border border-zinc-300 py-2 pr-8 pl-3 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                    <option value="featured">Recommended</option>
                    <option value="latest">Newest</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="rating">Top Rated</option>
                </select>

                <label class="flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-2 text-sm">
                    <input type="checkbox" wire:model.live="onSale" class="rounded text-teal-600 focus:ring-teal-600" />
                    On Sale
                </label>

                @if ($search !== '' || $onSale || $sort !== 'featured')
                    <button wire:click="clearFilters" class="text-sm text-teal-700 hover:underline">Clear</button>
                @endif
            </div>
        </div>

        @if ($page === 1 && ! $isSearch)
            @if ($this->category?->description)
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    {!! $this->category->description !!}
                </div>
            @elseif ($categoryFallbackDescription)
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    {{ $categoryFallbackDescription }}
                </div>
            @elseif ($brandIntro)
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    {{ $brandIntro }}
                </div>
            @endif
        @endif

        @if ($subcategories->isNotEmpty())
            <nav aria-label="Subcategories" class="mb-6 flex flex-wrap gap-2 text-sm">
                @foreach ($subcategories as $subcategory)
                    <a href="{{ route('shop.category', $subcategory->slug) }}" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">{{ $subcategory->name }}</a>
                @endforeach
            </nav>
        @endif

        <div wire:loading.class="opacity-50" wire:target="search,sort,onSale,clearFilters" class="transition-opacity">
            @if ($products->isEmpty())
                <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
                    <flux:icon.building-storefront class="mx-auto mb-3 size-10 text-zinc-300" />
                    <p class="text-zinc-500">No products match your filters.</p>
                    <a href="{{ route('shop.index') }}" wire:navigate class="mt-3 inline-block text-sm font-medium text-teal-700 hover:underline">Browse all products</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-shop.product-card :product="$product" />
                    @endforeach
                </div>

                @if ($hasMore)
                    <div wire:key="load-more-sentinel" wire:intersect="loadMore" class="mt-8 flex justify-center py-6">
                        <div wire:loading wire:target="loadMore" class="flex items-center gap-2 text-sm text-zinc-500">
                            <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                            Loading...
                        </div>
                    </div>
                @else
                    <p class="mt-8 text-center text-sm text-zinc-400">You've seen all {{ $totalCount }} products.</p>
                @endif

                {{-- Plain links so crawlers (and visitors without JavaScript) can reach every page of the catalogue. --}}
                @if (! $isSearch && $totalPages > 1)
                    <nav aria-label="Catalogue pages" class="mt-4 flex items-center justify-center gap-4 text-sm text-zinc-500">
                        @if ($page > 1)
                            <a href="{{ $this->listingUrl($page - 1) }}" rel="prev" class="hover:text-teal-700">&larr; Previous page</a>
                        @endif
                        <span>Page {{ $page }} of {{ $totalPages }}</span>
                        @if ($page < $totalPages)
                            <a href="{{ $this->listingUrl($page + 1) }}" rel="next" class="hover:text-teal-700">Next page &rarr;</a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </div>
</div>
