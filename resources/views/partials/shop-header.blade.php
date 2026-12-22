<header class="sticky top-0 z-40 w-full px-4 pt-4 pb-2">
    <div
        class="mx-auto flex max-w-5xl items-center gap-3 rounded-full border border-zinc-200/70 bg-white/90 px-3 py-2 shadow-sm backdrop-blur sm:gap-4 sm:px-4">
        <a href="{{ route('home') }}" wire:navigate class="flex shrink-0 items-center gap-2" aria-label="{{ config('app.name') }} home">
            @if ($logoUrl = \App\Support\SiteIdentity::logoUrl())
                <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" class="hidden h-9 w-auto max-w-40 object-contain sm:block" />
                <x-brand-mark class="size-9 sm:hidden" rounded="rounded-full" />
            @else
                <x-brand-mark class="size-9" rounded="rounded-full" />
                <span class="hidden text-lg font-bold text-zinc-900 sm:block">{{ Str::lower(config('app.name')) }}.</span>
            @endif
        </a>

        <div class="flex flex-1 items-center">
            <livewire:search-box :key="'search-' . request()->fullUrl()" />
        </div>

        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
            @auth
                <flux:dropdown position="bottom" align="end">
                    <button
                        class="flex items-center gap-2 rounded-full bg-zinc-100 py-1.5 pr-3 pl-1.5 text-sm hover:bg-zinc-200">
                        <span
                            class="flex size-7 items-center justify-center rounded-full bg-teal-600 text-xs font-bold text-white">
                            {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span
                            class="hidden font-medium text-zinc-700 sm:block">{{ Str::limit(auth()->user()->name, 14) }}</span>
                    </button>

                    <flux:menu>
                        <flux:menu.item :href="route('orders.index')" icon="clipboard-document-list" wire:navigate>
                            My Orders
                        </flux:menu.item>

                        @if (auth()->user()->isAdmin())
                            <flux:menu.item :href="route('admin.dashboard')" icon="squares-2x2" wire:navigate>
                                Admin Panel
                            </flux:menu.item>
                        @endif

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle">
                                Log out
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <a href="{{ route('login') }}" wire:navigate
                    class="rounded-full bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-200">
                    Sign in
                </a>
            @endauth

            <livewire:cart-badge />
        </div>
    </div>
</header>
