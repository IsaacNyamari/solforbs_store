<?php

use App\Models\Product;
use App\Services\Cart;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Product')] class extends Component {
    public Product $product;

    public int $quantity = 1;

    public int $activeImage = 0;

    public function mount(Product $product): void
    {
        abort_unless($product->is_active, 404);

        $this->product = $product->load(['images.mediaAsset', 'categories', 'category.parent', 'brand']);
    }

    /**
     * Related products are picked deterministically (same category, closest in
     * price) so crawlers see stable internal links instead of a random set.
     */
    #[Computed]
    public function relatedProducts()
    {
        $categoryIds = $this->product->categories->pluck('id');
        $price = (float) $this->product->price;

        return Product::query()
            ->active()
            ->where('id', '!=', $this->product->id)
            ->when($categoryIds->isNotEmpty(), fn ($query) => $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds)))
            ->orderByRaw('ABS(price - ?)', [$price])
            ->orderBy('id')
            ->limit(5)
            ->get();
    }

    public function incrementQuantity(): void
    {
        $this->quantity = min($this->quantity + 1, max($this->product->stock_quantity, 1));
    }

    public function decrementQuantity(): void
    {
        $this->quantity = max($this->quantity - 1, 1);
    }

    public function addToCart(Cart $cart): void
    {
        if ($this->product->stock_quantity < 1) {
            Flux::toast(variant: 'danger', text: 'This product is out of stock.');

            return;
        }

        $cart->add($this->product, $this->quantity);
        $this->dispatch('cart-updated');
        $this->dispatch('analytics', name: 'add_to_cart', params: [
            'currency' => $this->product->currency,
            'value' => round((float) $this->product->price * $this->quantity, 2),
            'items' => [['item_id' => (string) ($this->product->sku ?: $this->product->id), 'item_name' => $this->product->name, 'price' => (float) $this->product->price, 'quantity' => $this->quantity]],
        ]);

        Flux::toast(variant: 'success', text: "{$this->product->name} added to cart.");
    }
};
?>

<div>
    @php
        $breadcrumbs = collect([['name' => 'Home', 'url' => route('home')]])
            ->when($product->category?->parent, fn ($crumbs) => $crumbs->push(['name' => $product->category->parent->name, 'url' => route('shop.category', $product->category->parent->slug)]))
            ->when($product->category, fn ($crumbs) => $crumbs->push(['name' => $product->category->name, 'url' => route('shop.category', $product->category->slug)]))
            ->push(['name' => $product->name, 'url' => route('shop.product', $product->slug)]);

        $images = $product->images;
        $activeGalleryImage = $images->get($activeImage);
    @endphp

    <x-seo.meta
        :title="$product->seoTitle()"
        :description="$product->metaDescription()"
        :og-title="$product->socialTitle()"
        :og-description="$product->socialDescription()"
        :image="$product->displayImageUrl(1024)"
        :canonical="route('shop.product', $product->slug)"
        type="product"
        :json-ld="[\App\Support\StructuredData::product($product), \App\Support\StructuredData::breadcrumbs($breadcrumbs->all())]" />

    @if (config('seo.google_analytics_id'))
        <script>
            window.gtag && gtag('event', 'view_item', @js([
                'currency' => $product->currency,
                'value' => (float) $product->price,
                'items' => [['item_id' => (string) ($product->sku ?: $product->id), 'item_name' => $product->name, 'item_brand' => $product->brand?->name, 'item_category' => $product->category?->name, 'price' => (float) $product->price]],
            ]));
        </script>
    @endif

    <div class="mx-auto max-w-5xl px-4 py-6">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            @foreach ($breadcrumbs as $crumb)
                @if ($loop->last)
                    <span class="text-zinc-700" aria-current="page">{{ Str::limit($crumb['name'], 60) }}</span>
                @else
                    <a href="{{ $crumb['url'] }}" wire:navigate class="hover:text-teal-700">{{ $crumb['name'] }}</a>
                    <span class="mx-1">/</span>
                @endif
            @endforeach
        </nav>

        <div class="grid gap-8 lg:grid-cols-2">
            {{-- Gallery --}}
            <div>
                <div class="mb-3 aspect-square overflow-hidden rounded-xl border border-zinc-200 bg-white">
                    @if ($activeGalleryImage)
                        <x-shop.product-image :product="$product" :image="$activeGalleryImage"
                            :alt="$activeGalleryImage->altText($product->name, $activeImage)" :width="1024"
                            sizes="(min-width: 1024px) 480px, 100vw" :eager="true"
                            class="h-full w-full object-contain p-6" />
                    @elseif ($product->displayImageUrl())
                        <x-shop.product-image :product="$product" :width="1024" sizes="(min-width: 1024px) 480px, 100vw"
                            :eager="true" class="h-full w-full object-contain p-6" />
                    @else
                        <div class="flex h-full w-full items-center justify-center text-zinc-300">
                            <flux:icon.building-storefront class="size-16" />
                        </div>
                    @endif
                </div>

                @if ($images->count() > 1)
                    <div class="flex flex-wrap gap-2">
                        @foreach ($images as $index => $image)
                            <button wire:click="$set('activeImage', {{ $index }})"
                                aria-label="Show image {{ $index + 1 }} of {{ $images->count() }}"
                                class="size-16 overflow-hidden rounded-lg border-2 bg-white {{ $activeImage === $index ? 'border-teal-600' : 'border-zinc-200' }}">
                                <x-shop.product-image :product="$product" :image="$image"
                                    :alt="$image->altText($product->name, $index)" :width="320" sizes="64px"
                                    class="h-full w-full object-contain p-1" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div>
                @if ($product->brand)
                    <a href="{{ route('shop.brand', $product->brand->slug) }}" wire:navigate
                        class="mb-1 inline-block text-sm font-medium text-teal-700 hover:underline">{{ $product->brand->name }}</a>
                @endif

                <h1 class="mb-2 text-2xl font-bold text-zinc-900">{{ $product->name }}</h1>

                @if ($product->review_count > 0)
                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex items-center gap-0.5 text-amber-500">
                            @for ($i = 1; $i <= 5; $i++)
                                <flux:icon.star
                                    variant="{{ $i <= round($product->average_rating) ? 'solid' : 'outline' }}"
                                    class="size-4" />
                            @endfor
                        </div>
                        <span class="text-sm text-zinc-500">{{ $product->review_count }} reviews</span>
                    </div>
                @endif

                <div class="mb-4 flex items-baseline gap-3">
                    <span class="text-3xl font-extrabold text-zinc-900">{{ $product->currency }}
                        {{ number_format((float) $product->price, 0) }}</span>
                    @if ($product->hasGenuineDiscount())
                        <span class="text-lg text-zinc-400 line-through">
                            <span class="sr-only">Was</span>{{ number_format((float) $product->regular_price, 0) }}</span>
                    @endif
                </div>

                @if (filled($product->sku))
                    <p class="mb-4 text-xs text-zinc-500">SKU: {{ $product->sku }}</p>
                @endif

                @if ($product->short_description)
                    <div class="prose prose-sm mb-5 max-w-none text-zinc-600">
                        {!! $product->short_description !!}
                    </div>
                @endif

                <div class="mb-5 flex items-center gap-2 text-sm">
                    @if ($product->stock_quantity > 0)
                        <flux:icon.check-circle class="size-5 text-green-600" />
                        <span class="font-medium text-green-700">In Stock</span>
                        <span class="text-zinc-400">({{ $product->stock_quantity }} available)</span>
                    @else
                        <flux:icon.x-mark class="size-5 text-red-600" />
                        <span class="font-medium text-red-700">Out of Stock</span>
                    @endif
                </div>

                @if ($product->stock_quantity > 0)
                    <div class="flex items-center gap-3">
                        <div class="flex items-center rounded-lg border border-zinc-300">
                            <button wire:click="decrementQuantity" class="px-3 py-2 text-zinc-600 hover:bg-zinc-100">
                                <flux:icon.minus class="size-4" />
                            </button>
                            <span class="w-10 text-center font-medium">{{ $quantity }}</span>
                            <button wire:click="incrementQuantity" class="px-3 py-2 text-zinc-600 hover:bg-zinc-100">
                                <flux:icon.plus class="size-4" />
                            </button>
                        </div>

                        <button wire:click="addToCart"
                            class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-teal-600 px-6 py-3 font-semibold text-white transition hover:bg-teal-700">
                            <flux:icon.shopping-cart class="size-5" />
                            Add to Cart
                        </button>
                    </div>
                @endif

                <div class="mt-6 rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-sm text-zinc-600">
                    <p class="flex items-start gap-2">
                        <flux:icon.truck class="mt-0.5 size-4 shrink-0 text-teal-600" />
                        <span>
                            {{ \App\Support\Shipping::summary() }}
                            <a href="{{ route('delivery') }}" wire:navigate class="text-teal-700 hover:underline">Delivery information</a>
                        </span>
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 text-xs text-zinc-500">
                    <div class="flex items-center gap-1.5"><flux:icon.shield-check class="size-4 text-teal-600" /> 100%
                        Genuine Product</div>
                    <a href="{{ route('returns') }}" wire:navigate class="flex items-center gap-1.5 hover:text-teal-700"><flux:icon.arrow-path class="size-4 text-teal-600" />
                        {{ config('shop.returns.window_days') }}-Day Returns</a>
                    <div class="flex items-center gap-1.5"><flux:icon.credit-card class="size-4 text-teal-600" /> Secure
                        Paystack Checkout</div>
                </div>
            </div>
        </div>

        @if ($product->description)
            <section class="mt-10 rounded-xl border border-zinc-200 bg-white p-6">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Product Description</h2>
                <div class="prose prose-sm max-w-none text-zinc-600">
                    {!! $product->description !!}
                </div>
            </section>
        @endif

        @if ($product->categories->isNotEmpty() || $product->brand)
            <nav aria-label="Related collections" class="mt-6 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-zinc-500">Shop more:</span>
                @foreach ($product->categories->take(4) as $productCategory)
                    <a href="{{ route('shop.category', $productCategory->slug) }}" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">{{ $productCategory->name }}</a>
                @endforeach
                @if ($product->brand)
                    <a href="{{ route('shop.brand', $product->brand->slug) }}" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">All {{ $product->brand->name }} products</a>
                @endif
            </nav>
        @endif

        @if ($this->relatedProducts->isNotEmpty())
            <section class="mt-10">
                <h2 class="mb-4 text-xl font-bold text-zinc-900">You May Also Like</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($this->relatedProducts as $related)
                        <x-shop.product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
