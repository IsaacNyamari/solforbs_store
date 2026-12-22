{{--
    Horizontal product/category carousel: native scroll-snap (swipe on touch,
    trackpad on desktop) plus previous/next buttons. The track scrolls inside
    its own box, so the page itself never scrolls sideways.
--}}
@props([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkText' => 'View all',
    'icon' => null,
    'iconClass' => 'text-teal-600',
    'tone' => 'light',
])

@php
    $dark = $tone === 'dark';
@endphp

<section {{ $attributes->class(['min-w-0']) }}
    x-data="{
        atStart: true,
        atEnd: false,
        update() {
            const track = this.$refs.track;
            this.atStart = track.scrollLeft <= 4;
            this.atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        },
        scroll(direction) {
            const track = this.$refs.track;
            track.scrollBy({ left: direction * Math.max(track.clientWidth * 0.85, 200), behavior: 'smooth' });
        },
    }"
    x-init="$nextTick(() => update())">
    <div class="mb-4 flex items-end justify-between gap-3">
        <div class="min-w-0">
            <h2 class="flex items-center gap-2 text-xl font-extrabold tracking-tight sm:text-2xl {{ $dark ? 'text-white' : 'text-zinc-900' }}">
                @if ($icon)
                    <flux:icon :name="$icon" variant="solid" class="size-6 shrink-0 {{ $iconClass }}" />
                @endif
                <span class="truncate">{{ $title }}</span>
            </h2>
            @if ($subtitle || isset($meta))
                <div class="mt-1 text-sm {{ $dark ? 'text-zinc-300' : 'text-zinc-500' }}">{{ $meta ?? $subtitle }}</div>
            @endif
        </div>

        <div class="flex shrink-0 items-center gap-2">
            @if ($href)
                <a href="{{ $href }}" wire:navigate class="hidden text-sm font-semibold sm:inline {{ $dark ? 'text-teal-300 hover:text-white' : 'text-teal-700 hover:underline' }}">{{ $linkText }}</a>
            @endif
            <button type="button" x-on:click="scroll(-1)" x-bind:disabled="atStart" aria-label="Scroll {{ $title }} left"
                class="flex size-9 items-center justify-center rounded-full border transition disabled:opacity-30 {{ $dark ? 'border-white/20 text-white hover:bg-white/10' : 'border-zinc-200 bg-white text-zinc-700 shadow-sm hover:bg-zinc-50' }}">
                <flux:icon.chevron-left class="size-4" />
            </button>
            <button type="button" x-on:click="scroll(1)" x-bind:disabled="atEnd" aria-label="Scroll {{ $title }} right"
                class="flex size-9 items-center justify-center rounded-full border transition disabled:opacity-30 {{ $dark ? 'border-white/20 text-white hover:bg-white/10' : 'border-zinc-200 bg-white text-zinc-700 shadow-sm hover:bg-zinc-50' }}">
                <flux:icon.chevron-right class="size-4" />
            </button>
        </div>
    </div>

    <div x-ref="track" x-on:scroll.debounce.50ms="update()"
        class="no-scrollbar -mx-4 flex snap-x snap-mandatory scroll-px-4 gap-3 overflow-x-auto overscroll-x-contain px-4 pb-2 sm:gap-4">
        {{ $slot }}
    </div>

    @if ($href)
        <a href="{{ $href }}" wire:navigate class="mt-3 inline-flex items-center gap-1 text-sm font-semibold sm:hidden {{ $dark ? 'text-teal-300' : 'text-teal-700' }}">
            {{ $linkText }} <flux:icon.arrow-right class="size-4" />
        </a>
    @endif
</section>
