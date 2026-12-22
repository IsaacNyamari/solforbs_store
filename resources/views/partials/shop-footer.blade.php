<footer class="mt-12 border-t border-zinc-200 bg-zinc-900 pb-24 text-zinc-300 md:pb-0">
    <div class="mx-auto grid max-w-5xl grid-cols-2 gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <div class="mb-3 flex items-center gap-2">
                @if ($logoUrl = \App\Support\SiteIdentity::logoUrl())
                    <span class="inline-flex rounded-lg bg-white px-3 py-2">
                        <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" loading="lazy" class="h-8 w-auto max-w-40 object-contain" />
                    </span>
                @else
                    <x-brand-mark class="size-8" />
                    <span class="text-lg font-bold text-white">{{ config('app.name') }}</span>
                @endif
            </div>
            <p class="text-sm text-zinc-400">
                {{ $footerDescription }}
            </p>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">Shop</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('shop.index') }}" wire:navigate class="hover:text-white">All Products</a></li>
                <li><a href="{{ route('cart') }}" wire:navigate class="hover:text-white">My Cart</a></li>
                <li><a href="{{ route('orders.index') }}" wire:navigate class="hover:text-white">Order History</a></li>
                <li><a href="{{ route('delivery') }}" wire:navigate class="hover:text-white">Delivery Information</a></li>
                <li><a href="{{ route('returns') }}" wire:navigate class="hover:text-white">Returns &amp; Refunds</a></li>
                <li><a href="{{ route('contact') }}" wire:navigate class="hover:text-white">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">Customer Care</h3>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $contactPhone) }}" class="flex items-center gap-2 hover:text-white">
                        <flux:icon.phone class="size-4" /> {{ $contactPhone }}
                    </a>
                </li>
                <li class="flex items-center gap-2"><flux:icon.chat-bubble-left-right class="size-4" />
                    {{ config('mail.from.address') }}</li>
                <li class="flex items-center gap-2">
                    <flux:icon.clock class="size-4" /> {{ $footerHours }}
                </li>
                <li class="flex items-center gap-2">
                    <flux:icon.truck class="size-4" /> Online store, delivery only
                </li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">We Accept</h3>
            <div class="flex items-center gap-2 rounded-lg bg-white/5 px-3 py-2 text-sm">
                <flux:icon.credit-card class="size-5 text-teal-400" />
                {{ $footerWeAcceptText }}
            </div>
        </div>
    </div>

    <div class="flex flex-col items-center gap-2 border-t border-white/10 px-4 py-4 text-center text-xs text-zinc-500 lg:flex-row lg:justify-center lg:gap-6">
        <span>{{ strtr($footerCopyrightText, ['{year}' => now()->year, '{store}' => config('app.name')]) }}</span>
        <span class="flex flex-wrap justify-center gap-x-4 gap-y-1">
            <a href="{{ route('returns') }}" wire:navigate class="hover:text-white">Returns &amp; refunds</a>
            <a href="{{ route('terms') }}" wire:navigate class="hover:text-white">Terms</a>
            <a href="{{ route('privacy') }}" wire:navigate class="hover:text-white">Privacy</a>
            <a href="{{ route('cookies') }}" wire:navigate class="hover:text-white">Cookies</a>
            <button type="button" x-data x-on:click="window.dispatchEvent(new Event('open-cookie-settings'))" class="hover:text-white">Cookie settings</button>
        </span>
    </div>
</footer>
