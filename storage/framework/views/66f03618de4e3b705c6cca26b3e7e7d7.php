<?php # [BlazeFolded]:{flux::icon.magnifying-glass}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/magnifying-glass.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.building-storefront}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/building-storefront.blade.php}:{1788798826} ?>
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
    <?php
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
    ?>

    
    <?php if (isset($component)) { $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo.meta','data' => ['title' => $seoTitle,'description' => $seoDescription,'canonical' => $this->listingUrl($page),'robots' => $isSearch || ($totalCount === 0 && ! $onSale) ? 'noindex, follow' : null,'jsonLd' => $isSearch ? [] : [
            \App\Support\StructuredData::breadcrumbs($breadcrumbs->all()),
            \App\Support\StructuredData::itemList($products, $pageTitle, $offset + 1),
        ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo.meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seoTitle),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seoDescription),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($this->listingUrl($page)),'robots' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isSearch || ($totalCount === 0 && ! $onSale) ? 'noindex, follow' : null),'json-ld' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isSearch ? [] : [
            \App\Support\StructuredData::breadcrumbs($breadcrumbs->all()),
            \App\Support\StructuredData::itemList($products, $pageTitle, $offset + 1),
        ])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $attributes = $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $component = $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>

    <div class="mx-auto max-w-5xl px-4 py-6">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last): ?>
                    <span class="text-zinc-700" aria-current="page"><?php echo e($crumb['name']); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($crumb['url']); ?>" wire:navigate class="hover:text-teal-700"><?php echo e($crumb['name']); ?></a>
                    <span class="mx-1">/</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900"><?php echo e($pageTitle); ?></h1>
                <p class="text-sm text-zinc-500">
                    Showing <?php echo e($products->count()); ?> of <?php echo e($totalCount); ?> products
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page > 1): ?>
                        &middot; page <?php echo e($page); ?> of <?php echo e($totalPages); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <label for="listing-search" class="sr-only">Filter products</label>
                    <input id="listing-search" type="text" wire:model.live.debounce.400ms="search" placeholder="Filter by name or SKU..."
                        class="rounded-lg border border-zinc-300 py-2 pr-3 pl-9 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-zinc-400" wire:loading.remove="" wire:target="search" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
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

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== '' || $onSale || $sort !== 'featured'): ?>
                    <button wire:click="clearFilters" class="text-sm text-teal-700 hover:underline">Clear</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page === 1 && ! $isSearch): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->category?->description): ?>
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    <?php echo $this->category->description; ?>

                </div>
            <?php elseif($categoryFallbackDescription): ?>
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    <?php echo e($categoryFallbackDescription); ?>

                </div>
            <?php elseif($brandIntro): ?>
                <div class="prose prose-sm mb-6 max-w-none rounded-xl border border-zinc-200 bg-white p-5 text-zinc-600">
                    <?php echo e($brandIntro); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subcategories->isNotEmpty()): ?>
            <nav aria-label="Subcategories" class="mb-6 flex flex-wrap gap-2 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('shop.category', $subcategory->slug)); ?>" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700"><?php echo e($subcategory->name); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </nav>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div wire:loading.class="opacity-50" wire:target="search,sort,onSale,clearFilters" class="transition-opacity">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isEmpty()): ?>
                <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mx-auto mb-3 size-10 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    <p class="text-zinc-500">No products match your filters.</p>
                    <a href="<?php echo e(route('shop.index')); ?>" wire:navigate class="mt-3 inline-block text-sm font-medium text-teal-700 hover:underline">Browse all products</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal789b6d25aea4eb0119c589010e2d673d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal789b6d25aea4eb0119c589010e2d673d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal789b6d25aea4eb0119c589010e2d673d)): ?>
<?php $attributes = $__attributesOriginal789b6d25aea4eb0119c589010e2d673d; ?>
<?php unset($__attributesOriginal789b6d25aea4eb0119c589010e2d673d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal789b6d25aea4eb0119c589010e2d673d)): ?>
<?php $component = $__componentOriginal789b6d25aea4eb0119c589010e2d673d; ?>
<?php unset($__componentOriginal789b6d25aea4eb0119c589010e2d673d); ?>
<?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasMore): ?>
                    <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'load-more-sentinel'; ?>wire:key="load-more-sentinel" wire:intersect="loadMore" class="mt-8 flex justify-center py-6">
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
                <?php else: ?>
                    <p class="mt-8 text-center text-sm text-zinc-400">You've seen all <?php echo e($totalCount); ?> products.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $isSearch && $totalPages > 1): ?>
                    <nav aria-label="Catalogue pages" class="mt-4 flex items-center justify-center gap-4 text-sm text-zinc-500">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page > 1): ?>
                            <a href="<?php echo e($this->listingUrl($page - 1)); ?>" rel="prev" class="hover:text-teal-700">&larr; Previous page</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span>Page <?php echo e($page); ?> of <?php echo e($totalPages); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page < $totalPages): ?>
                            <a href="<?php echo e($this->listingUrl($page + 1)); ?>" rel="next" class="hover:text-teal-700">Next page &rarr;</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </nav>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡products.blade.php ENDPATH**/ ?>