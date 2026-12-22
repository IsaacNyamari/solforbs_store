@props(['product'])

<div class="group relative flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-lg">
    <a href="{{ route('shop.product', $product->slug) }}" wire:navigate class="relative block aspect-square overflow-hidden bg-zinc-50">
        @if ($product->hasGenuineDiscount())
            <span class="absolute top-2 left-2 z-10 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 px-2 py-0.5 text-xs font-bold text-white shadow-sm">
                -{{ (int) round((1 - (float) $product->price / (float) $product->regular_price) * 100) }}%
            </span>
        @elseif ($product->on_sale)
            <span class="absolute top-2 left-2 z-10 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-bold text-white">Sale</span>
        @endif

        @if ($product->displayImageUrl())
            <x-shop.product-image
                :product="$product"
                :width="320"
                sizes="(min-width: 1024px) 240px, (min-width: 640px) 33vw, 50vw"
                class="h-full w-full object-contain p-4 transition duration-300 group-hover:scale-105"
            />
        @else
            <div class="flex h-full w-full items-center justify-center text-zinc-300">
                <flux:icon.building-storefront class="size-12" />
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-1.5 p-3">
        <a href="{{ route('shop.product', $product->slug) }}" wire:navigate>
            <h3 class="line-clamp-2 min-h-10 text-sm font-medium text-zinc-800 hover:text-teal-700">
                {{ $product->name }}
            </h3>
        </a>

        @if ($product->review_count > 0)
            <div class="flex items-center gap-1 text-amber-500">
                @for ($i = 1; $i <= 5; $i++)
                    <flux:icon.star variant="{{ $i <= round($product->average_rating) ? 'solid' : 'outline' }}" class="size-3.5" />
                @endfor
                <span class="text-xs text-zinc-400">({{ $product->review_count }})</span>
            </div>
        @else
            <div class="text-xs text-zinc-400">No rating available</div>
        @endif

        <div class="mt-auto flex items-baseline gap-2 pt-1">
            <span class="text-lg font-bold text-zinc-900">{{ $product->currency }} {{ number_format((float) $product->price, 0) }}</span>
            @if ($product->on_sale && (float) $product->regular_price > (float) $product->price)
                <span class="text-xs text-zinc-400 line-through">{{ number_format((float) $product->regular_price, 0) }}</span>
            @endif
        </div>

        @if ($product->stock_quantity > 0)
            <button
                wire:click="addToCart({{ $product->id }})"
                class="mt-2 flex w-full items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-teal-700"
            >
                <flux:icon.shopping-cart class="size-4" />
                Add to Cart
            </button>
        @else
            <button disabled class="mt-2 w-full rounded-lg bg-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-500">
                Out of Stock
            </button>
        @endif
    </div>
</div>
