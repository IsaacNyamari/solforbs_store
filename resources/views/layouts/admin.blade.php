<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php($robots = 'noindex, nofollow')
        @include('partials.head')
        @vite('resources/js/echo.js')
    </head>
    <body class="min-h-screen overflow-x-hidden bg-white">
        @include('partials.loading-bar')

        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50">
            <flux:sidebar.header>
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-2">
                    <x-brand-mark class="size-8" />
                    <span class="font-bold text-zinc-900">Admin Panel</span>
                </a>
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Store')" class="grid">
                    <flux:sidebar.item icon="squares-2x2" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                        Dashboard
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="cube" :href="route('admin.products.index')" :current="request()->routeIs('admin.products.*')" wire:navigate>
                        Products &amp; Inventory
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="photo" :href="route('admin.images')" :current="request()->routeIs('admin.images')" wire:navigate>
                        Image Migration
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="shopping-bag" :href="route('admin.orders.index')" :current="request()->routeIs('admin.orders.*')" wire:navigate>
                        Orders
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="tag" :href="route('admin.categories.index')" :current="request()->routeIs('admin.categories.*')" wire:navigate>
                        Categories
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="sparkles" :href="route('admin.brands.index')" :current="request()->routeIs('admin.brands.*')" wire:navigate>
                        Brands
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="users" :href="route('admin.customers.index')" :current="request()->routeIs('admin.customers.*')" wire:navigate>
                        Customers
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="inbox" :href="route('admin.messages.index')" :current="request()->routeIs('admin.messages.*')" wire:navigate :badge="$unreadMessagesCount ?: null">
                        Messages
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chart-bar" :href="route('admin.reports')" :current="request()->routeIs('admin.reports')" wire:navigate>
                        Sales Reports
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="arrow-down-tray" :href="route('admin.exports.index')" :current="request()->routeIs('admin.exports.*')" wire:navigate>
                        Exports &amp; Price List
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Configuration')" class="grid">
                    <flux:sidebar.item icon="paint-brush" :href="route('admin.customization')" :current="request()->routeIs('admin.customization')" wire:navigate>
                        Customize Store
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings')" :current="request()->routeIs('admin.settings')" wire:navigate>
                        Settings
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="rocket-launch" :href="route('admin.deployments')" :current="request()->routeIs('admin.deployments')" wire:navigate>
                        Deployments
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="building-storefront" :href="route('home')" wire:navigate>
                    Back to Store
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
        </flux:header>

        <flux:main>
            {{ $slot }}
        </flux:main>

        @persist('admin-alerts')
            <livewire:admin-alerts />
        @endpersist

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
        @include('partials.force-light-appearance')
    </body>
</html>
