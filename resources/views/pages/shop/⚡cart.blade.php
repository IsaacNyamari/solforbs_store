<?php

use App\Services\Cart;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Your Cart')] class extends Component {
    public function updateQuantity(int $productId, int $quantity, Cart $cart): void
    {
        $cart->update($productId, $quantity);
        $this->dispatch('cart-updated');
    }

    public function removeItem(int $productId, Cart $cart): void
    {
        $cart->remove($productId);
        $this->dispatch('cart-updated');
        Flux::toast(variant: 'success', text: 'Item removed from cart.');
    }

    public function with(Cart $cart): array
    {
        $items = $cart->items();

        return [
            'items' => $items,
            'subtotal' => $cart->subtotal(),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">Your Cart</h1>

    @if ($items->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-20 text-center">
            <flux:icon.shopping-cart class="mx-auto mb-4 size-12 text-zinc-300" />
            <p class="mb-4 text-zinc-500">Your cart is empty.</p>
            <a href="{{ route('shop.index') }}" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700">
                Start Shopping
            </a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="divide-y divide-zinc-200 rounded-xl border border-zinc-200 bg-white">
                    @foreach ($items as $item)
                        <div wire:key="cart-item-{{ $item['product']->id }}" class="flex gap-4 p-4">
                            <a href="{{ route('shop.product', $item['product']->slug) }}" wire:navigate
                                class="size-20 shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                                @if ($item['product']->displayImageUrl())
                                    <img src="{{ $item['product']->displayImageUrl(320) }}" loading="lazy" alt="{{ $item['product']->name }}"
                                        class="h-full w-full object-contain p-1" />
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col justify-between">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="{{ route('shop.product', $item['product']->slug) }}" wire:navigate
                                        class="text-sm font-medium text-zinc-800 hover:text-teal-700">
                                        {{ $item['product']->name }}
                                    </a>
                                    <button wire:click="removeItem({{ $item['product']->id }})"
                                        class="text-zinc-400 hover:text-red-600">
                                        <flux:icon.trash class="size-4" />
                                    </button>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center rounded-lg border border-zinc-300">
                                        <button
                                            wire:click="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] - 1 }})"
                                            class="px-2.5 py-1 text-zinc-600 hover:bg-zinc-100">
                                            <flux:icon.minus class="size-3.5" />
                                        </button>
                                        <span
                                            class="w-8 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                                        <button
                                            wire:click="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] + 1 }})"
                                            class="px-2.5 py-1 text-zinc-600 hover:bg-zinc-100">
                                            <flux:icon.plus class="size-3.5" />
                                        </button>
                                    </div>

                                    <span class="font-semibold text-zinc-900">
                                        {{ $item['product']->currency }} {{ number_format($item['subtotal'], 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('shop.index') }}" wire:navigate
                    class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-teal-700 hover:underline">
                    <flux:icon.chevron-left class="size-4" />
                    Continue Shopping
                </a>
            </div>

            <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Summary</h2>

                <div class="mb-4 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span>KES {{ number_format($subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Delivery</span>
                        <span class="text-green-600">Calculated at checkout</span>
                    </div>
                </div>

                <div class="mb-5 flex justify-between border-t border-zinc-200 pt-3 text-base font-bold text-zinc-900">
                    <span>Total</span>
                    <span>KES {{ number_format($subtotal, 0) }}</span>
                </div>

                <a href="{{ route('checkout') }}" wire:navigate
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700">
                    Proceed to Checkout
                    <flux:icon.chevron-right class="size-4" />
                </a>
            </div>
        </div>
    @endif
</div>
