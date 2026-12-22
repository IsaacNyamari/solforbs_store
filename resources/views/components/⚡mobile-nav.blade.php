<?php

use App\Services\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Bottom navigation for phones and small tablets: Home, Shop, a raised Cart
 * button with the item count, Deals and Account. Persisted across
 * wire:navigate, so the active tab is tracked in the browser.
 */
new class extends Component {
    public int $count = 0;

    public function mount(Cart $cart): void
    {
        $this->count = $cart->count();
    }

    #[On('cart-updated')]
    public function refreshCount(Cart $cart): void
    {
        $this->count = $cart->count();
    }
};
?>

<nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:hidden print:hidden"
    x-data="{
        path: window.location.pathname,
        search: window.location.search,
        is(name) {
            const p = this.path;
            switch (name) {
                case 'home': return p === '/';
                case 'deals': return p.startsWith('/shop') && this.search.includes('on_sale=1');
                case 'shop': return (p.startsWith('/shop') || p.startsWith('/category') || p.startsWith('/brand') || p.startsWith('/product')) && ! this.search.includes('on_sale=1');
                case 'cart': return p.startsWith('/cart') || p.startsWith('/checkout');
                case 'account': return p.startsWith('/orders') || p.startsWith('/login') || p.startsWith('/register') || p.startsWith('/settings');
            }
            return false;
        },
    }"
    x-on:livewire:navigated.window="path = window.location.pathname; search = window.location.search">
    <div class="relative mx-auto grid h-16 max-w-md grid-cols-5 items-center rounded-2xl bg-teal-600 px-1 text-white shadow-xl shadow-teal-900/25">
        @php
            $tabs = [
                ['key' => 'home', 'label' => 'Home', 'icon' => 'home', 'href' => route('home')],
                ['key' => 'shop', 'label' => 'Shop', 'icon' => 'squares-2x2', 'href' => route('shop.index')],
                null,
                ['key' => 'deals', 'label' => 'Deals', 'icon' => 'fire', 'href' => route('shop.index', ['on_sale' => 1])],
                auth()->check()
                    ? ['key' => 'account', 'label' => 'Orders', 'icon' => 'user', 'href' => route('orders.index')]
                    : ['key' => 'account', 'label' => 'Sign in', 'icon' => 'user', 'href' => route('login')],
            ];
        @endphp

        @foreach ($tabs as $tab)
            @if ($tab === null)
                {{-- Raised cart button --}}
                <div class="flex justify-center">
                    <a href="{{ route('cart') }}" wire:navigate aria-label="Cart, {{ $count }} {{ Str::plural('item', $count) }}"
                        class="absolute -top-6 left-1/2 flex size-16 -translate-x-1/2 items-center justify-center rounded-full bg-white text-teal-700 shadow-lg ring-4 ring-teal-600 transition active:scale-95"
                        x-bind:class="is('cart') ? 'ring-lime-300' : 'ring-teal-600'">
                        <flux:icon.shopping-cart class="size-7" />
                        @if ($count > 0)
                            <span class="absolute -top-0.5 -right-0.5 flex h-6 min-w-6 items-center justify-center rounded-full bg-orange-500 px-1 text-xs font-bold text-white ring-2 ring-white">
                                {{ $count > 99 ? '99+' : $count }}
                            </span>
                        @endif
                    </a>
                    <span class="mt-9 text-[10px] font-semibold" x-bind:class="is('cart') ? 'text-white' : 'text-teal-100/80'">Cart</span>
                </div>
            @else
                <a href="{{ $tab['href'] }}" wire:navigate
                    class="flex h-full flex-col items-center justify-center gap-0.5 rounded-xl transition active:scale-95"
                    x-bind:class="is('{{ $tab['key'] }}') ? 'text-white' : 'text-teal-100/80 hover:text-white'"
                    x-bind:aria-current="is('{{ $tab['key'] }}') ? 'page' : null">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full transition"
                        x-bind:class="is('{{ $tab['key'] }}') ? 'bg-white/20' : ''">
                        <flux:icon :name="$tab['icon']" class="size-5" />
                    </span>
                    <span class="text-[10px] font-semibold">{{ $tab['label'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</nav>
