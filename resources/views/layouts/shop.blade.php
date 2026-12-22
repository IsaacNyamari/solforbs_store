<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        {{-- Live order progress needs Echo; other shop pages do not open a socket. --}}
        @if (request()->routeIs('orders.show'))
            @vite('resources/js/echo.js')
        @endif
    </head>
    <body class="min-h-screen overflow-x-hidden bg-zinc-50 text-zinc-900">
        @include('partials.loading-bar')
        @include('partials.shop-header')

        <main class="min-h-[60vh]">
            {{ $slot }}
        </main>

        @include('partials.shop-footer')

        @persist('mobile-nav')
            <livewire:mobile-nav />
        @endpersist

        @if (\App\Services\Assistant\ShoppingAssistant::isEnabled())
            @persist('shop-assistant')
                <livewire:shop-assistant />
            @endpersist
        @endif

        @persist('cookie-consent')
            @include('partials.cookie-consent')
        @endpersist

        @persist('toast')
            <flux:toast.group position="top left">
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
        @include('partials.force-light-appearance')
    </body>
</html>
