<?php

use App\Livewire\Concerns\AddsToCart;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\Shipping;
use App\Support\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Shop Genuine Electronics & Gadgets')] class extends Component {
    use AddsToCart;

    private const BUDGET_PRICE = 2000;

    /**
     * Today's deals are a different selection every day (seeded by the date),
     * so the "ends at midnight" countdown is true: tomorrow brings new ones.
     */
    #[Computed]
    public function todaysDeals(): Collection
    {
        return $this->discounted()->orderByRaw('(regular_price - price) * 1.0 / regular_price DESC')->limit(60)->get()
            ->shuffle($this->dailySeed())
            ->take(12)
            ->values();
    }

    /**
     * Big-ticket deals with a picture, for the hero slideshow.
     */
    #[Computed]
    public function heroDeals(): Collection
    {
        return $this->discounted()
            ->whereNotNull('image_asset_id')
            ->where('price', '>=', 3000)
            ->orderByRaw('(regular_price - price) * 1.0 / regular_price DESC')
            ->limit(30)
            ->get()
            ->shuffle($this->dailySeed() + 1)
            ->take(3)
            ->values();
    }

    #[Computed]
    public function biggestSavings(): Collection
    {
        return $this->discounted()->orderByRaw('(regular_price - price) DESC')->limit(12)->get();
    }

    #[Computed]
    public function budgetPicks(): Collection
    {
        return Product::query()->active()
            ->where('price', '<', self::BUDGET_PRICE)
            ->orderByDesc('on_sale')
            ->orderByRaw('CASE WHEN regular_price > price THEN (regular_price - price) * 1.0 / regular_price ELSE 0 END DESC')
            ->limit(12)
            ->get();
    }

    #[Computed]
    public function newArrivals(): Collection
    {
        return Product::query()->active()->latest('id')->limit(12)->get();
    }

    /**
     * @return array<int, array{name: string, slug: string, count: int, image: ?string, max_discount: int}>
     */
    #[Computed]
    public function categories(): array
    {
        return Cache::remember('home:categories', 3600, function (): array {
            return Category::query()
                ->whereHas('products', fn (Builder $query) => $query->active())
                ->withCount(['products' => fn (Builder $query) => $query->active()])
                ->orderByDesc('products_count')
                ->limit(12)
                ->get()
                ->map(function (Category $category): array {
                    $products = $category->products()->active();
                    $image = $category->displayImageUrl()
                        ?? (clone $products)->whereNotNull('image_asset_id')->orderByDesc('price')->first()?->displayImageUrl(320);
                    $maxDiscount = (clone $products)->where('on_sale', true)->whereColumn('price', '<', 'regular_price')
                        ->selectRaw('MAX((regular_price - price) * 1.0 / regular_price) as max_discount')->value('max_discount');

                    return [
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'count' => (int) $category->products_count,
                        'image' => $image,
                        'max_discount' => (int) floor((float) $maxDiscount * 100),
                    ];
                })
                ->all();
        });
    }

    /**
     * @return array<int, array{name: string, slug: string, count: int}>
     */
    #[Computed]
    public function brands(): array
    {
        return Cache::remember('home:brands', 3600, fn (): array => Brand::query()
            ->withCount(['products' => fn (Builder $query) => $query->active()])
            ->whereHas('products', fn (Builder $query) => $query->active())
            ->orderByDesc('products_count')
            ->limit(18)
            ->get()
            ->map(fn (Brand $brand) => ['name' => $brand->name, 'slug' => $brand->slug, 'count' => (int) $brand->products_count])
            ->all());
    }

    /**
     * @return array{products: int, deals: int, max_discount: int}
     */
    #[Computed]
    public function stats(): array
    {
        return Cache::remember('home:stats', 600, fn (): array => [
            'products' => Product::query()->active()->count(),
            'deals' => $this->discounted()->count(),
            'max_discount' => (int) floor((float) $this->discounted()->selectRaw('MAX((regular_price - price) * 1.0 / regular_price) as max_discount')->value('max_discount') * 100),
        ]);
    }

    /**
     * @return Builder<Product>
     */
    protected function discounted(): Builder
    {
        return Product::query()->active()->where('on_sale', true)->whereColumn('price', '<', 'regular_price')->where('regular_price', '>', 0);
    }

    protected function dailySeed(): int
    {
        return (int) now('Africa/Nairobi')->format('Ymd');
    }

    public function with(): array
    {
        return [
            'heroBadgeText' => SiteContent::get('hero_badge_text', 'Legendary Tech Deals'),
            'heroTitle' => SiteContent::get('hero_title', 'Genuine Electronics & Gadgets, Delivered Fast Across Kenya'),
            'heroSubtitle' => SiteContent::get('hero_subtitle', 'Routers, MiFi devices, laptops, accessories and more, all backed by our value promise and secure Paystack checkout.'),
            'heroButtonText' => SiteContent::get('hero_button_text', 'Shop All Products'),
            'promoText' => SiteContent::get('promo_bar_text', 'Free Delivery in Nairobi on Orders of KES 5,000+ · Pay Securely with Paystack'),
            'dealsEndAt' => now('Africa/Nairobi')->endOfDay()->toIso8601String(),
            'freeThreshold' => Shipping::freeThreshold(),
        ];
    }
};
?>

<div class="overflow-x-clip">
    @php
        $discount = fn ($product) => (int) round((1 - (float) $product->price / max(1, (float) $product->regular_price)) * 100);
        $money = fn ($amount) => 'KES ' . number_format((float) $amount, 0);
        $heroThemes = [
            ['bg' => 'from-rose-600 via-orange-500 to-amber-400', 'chip' => 'bg-white/20 text-white'],
            ['bg' => 'from-violet-700 via-fuchsia-600 to-pink-500', 'chip' => 'bg-white/20 text-white'],
            ['bg' => 'from-sky-700 via-cyan-600 to-teal-500', 'chip' => 'bg-white/20 text-white'],
        ];
        $categoryTints = ['from-teal-50 to-emerald-100', 'from-orange-50 to-amber-100', 'from-sky-50 to-indigo-100', 'from-rose-50 to-pink-100', 'from-lime-50 to-green-100', 'from-violet-50 to-purple-100'];
        $tickerItems = array_values(array_filter(array_map('trim', explode('·', (string) $promoText))));
        $tickerItems = array_merge($tickerItems, [
            'Online orders, delivered to your door',
            $this->stats['deals'] > 0 ? number_format($this->stats['deals']) . ' products on offer right now' : null,
            'Pay with M-Pesa',
            'Genuine products',
        ]);
        $tickerItems = array_values(array_filter($tickerItems));
        $collage = $this->todaysDeals->filter(fn ($product) => $product->displayImageUrl())->take(3)->values();
        $spotlightCategories = collect($this->categories)->filter(fn ($category) => $category['max_discount'] >= 10)->take(2)->values();
    @endphp
    <x-seo.meta
        title="Buy Electronics & Gadgets Online in Kenya"
        :description="'Shop electronics and gadgets online in Kenya, including ' . collect($this->categories)->pluck('name')->take(4)->implode(', ') . '. Daily deals, prices in KES, delivery across Kenya and secure Paystack checkout.'"
        :canonical="route('home')"
        :json-ld="[\App\Support\StructuredData::organization(), \App\Support\StructuredData::website()]" />

    {{-- Promo ticker --}}
    <div class="overflow-hidden border-y border-zinc-900 bg-zinc-900 py-2 text-white" aria-label="Store offers">
        <div class="flex w-max animate-marquee items-center [--marquee-duration:45s]">
            @foreach ([0, 1] as $copy)
                <div class="flex shrink-0 items-center" @if ($copy) aria-hidden="true" @endif>
                    @foreach (array_merge($tickerItems, $tickerItems) as $item)
                        <span class="flex items-center gap-3 px-5 text-xs font-semibold tracking-wide whitespace-nowrap uppercase sm:text-sm">
                            <flux:icon.bolt variant="solid" class="size-4 text-lime-400" />
                            {{ $item }}
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4">
        {{-- Hero: slideshow + offer tiles --}}
        <section class="mt-5 grid gap-4 lg:grid-cols-3">
            @php
                $slideCount = 1 + $this->heroDeals->count();
            @endphp
            <div class="relative min-w-0 overflow-hidden rounded-3xl lg:col-span-2"
                x-data="{
                    index: 0,
                    count: {{ $slideCount }},
                    timer: null,
                    touchX: null,
                    go(i) { this.index = (i + this.count) % this.count; this.restart(); },
                    next() { this.go(this.index + 1); },
                    prev() { this.go(this.index - 1); },
                    restart() {
                        clearInterval(this.timer);
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || this.count < 2) return;
                        this.timer = setInterval(() => this.index = (this.index + 1) % this.count, 6000);
                    },
                }"
                x-init="restart()"
                x-on:mouseenter="clearInterval(timer)"
                x-on:mouseleave="restart()"
                x-on:touchstart.passive="touchX = $event.touches[0].clientX"
                x-on:touchend="if (touchX !== null) { const dx = $event.changedTouches[0].clientX - touchX; if (Math.abs(dx) > 40) { dx < 0 ? next() : prev(); } touchX = null; }"
                role="region" aria-roledescription="carousel" aria-label="Featured offers">

                <div class="grid">
                    {{-- Slide 1: store intro --}}
                    <div class="col-start-1 row-start-1 transition-opacity duration-700"
                        x-bind:class="index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                        x-bind:aria-hidden="index !== 0" role="group" aria-roledescription="slide" aria-label="1 of {{ $slideCount }}">
                        <div class="relative flex h-full min-h-[26rem] flex-col justify-center overflow-hidden bg-gradient-to-br from-teal-900 via-teal-700 to-emerald-500 p-6 text-white sm:min-h-[24rem] sm:p-10">
                            <div class="pointer-events-none absolute -top-24 -right-24 size-80 rounded-full bg-lime-300/30 blur-3xl"></div>
                            <div class="pointer-events-none absolute -bottom-24 left-10 size-72 rounded-full bg-cyan-300/20 blur-3xl"></div>

                            <div class="relative z-10 grid items-center gap-6 sm:grid-cols-5">
                                <div class="sm:col-span-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold tracking-wide uppercase backdrop-blur">
                                        <flux:icon.sparkles class="size-3.5 text-lime-300" /> {{ $heroBadgeText }}
                                    </span>
                                    <h1 class="mt-4 text-3xl leading-[1.08] font-extrabold tracking-tight text-balance sm:text-4xl xl:text-5xl">{{ $heroTitle }}</h1>
                                    <p class="mt-4 max-w-md text-sm text-teal-50/90 sm:text-base">{{ $heroSubtitle }}</p>
                                    <div class="mt-6 flex flex-wrap gap-3">
                                        <a href="{{ route('shop.index') }}" wire:navigate
                                            class="inline-flex items-center gap-2 rounded-full bg-lime-400 px-5 py-3 text-sm font-bold text-zinc-900 shadow-lg shadow-lime-900/20 transition hover:-translate-y-0.5 hover:bg-lime-300">
                                            {{ $heroButtonText }} <flux:icon.arrow-right class="size-4" />
                                        </a>
                                        <a href="#todays-deals"
                                            class="inline-flex items-center gap-2 rounded-full border border-white/40 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                                            <flux:icon.fire class="size-4 text-orange-300" /> Today's deals
                                        </a>
                                    </div>
                                </div>

                                @if ($collage->isNotEmpty())
                                    <div class="relative hidden h-56 sm:col-span-2 sm:block" aria-hidden="true">
                                        @foreach ($collage as $i => $product)
                                            <div @class([
                                                'absolute flex items-center justify-center overflow-hidden rounded-2xl bg-white p-3 shadow-2xl ring-1 ring-black/5',
                                                'top-0 right-2 size-36 rotate-6' => $i === 0,
                                                'bottom-0 left-0 size-32 -rotate-6' => $i === 1,
                                                'right-16 bottom-6 size-24 rotate-2' => $i === 2,
                                            ])>
                                                <img src="{{ $product->displayImageUrl(320) }}" alt="" class="h-full w-full object-contain" loading="eager" />
                                                <span class="absolute top-1.5 left-1.5 rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold text-white">-{{ $discount($product) }}%</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Deal slides --}}
                    @foreach ($this->heroDeals as $i => $product)
                        @php
                            $theme = $heroThemes[$i % count($heroThemes)];
                            $slide = $i + 1;
                        @endphp
                        <div class="col-start-1 row-start-1 transition-opacity duration-700"
                            x-bind:class="index === {{ $slide }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                            x-bind:aria-hidden="index !== {{ $slide }}" role="group" aria-roledescription="slide" aria-label="{{ $slide + 1 }} of {{ $slideCount }}">
                            <a href="{{ route('shop.product', $product->slug) }}" wire:navigate
                                class="group relative flex h-full min-h-[26rem] items-center overflow-hidden bg-gradient-to-br {{ $theme['bg'] }} p-6 text-white sm:min-h-[24rem] sm:p-10">
                                <div class="pointer-events-none absolute -right-20 -bottom-28 size-96 rounded-full bg-white/15 blur-2xl"></div>
                                <div class="relative z-10 grid w-full items-center gap-6 sm:grid-cols-2">
                                    <div class="order-2 sm:order-1">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold tracking-wide uppercase {{ $theme['chip'] }}">
                                            <flux:icon.tag class="size-3.5" /> Deal of the day
                                        </span>
                                        <p class="mt-3 text-5xl font-black tracking-tight sm:text-6xl">-{{ $discount($product) }}%</p>
                                        <h2 class="mt-2 line-clamp-2 text-lg font-bold sm:text-xl">{{ $product->name }}</h2>
                                        <p class="mt-3 flex flex-wrap items-baseline gap-x-3">
                                            <span class="text-2xl font-extrabold">{{ $money($product->price) }}</span>
                                            <span class="text-sm text-white/70 line-through">{{ $money($product->regular_price) }}</span>
                                        </p>
                                        <p class="text-sm font-semibold text-white/90">You save {{ $money((float) $product->regular_price - (float) $product->price) }}</p>
                                        <span class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-bold text-zinc-900 transition group-hover:gap-3">
                                            Grab the deal <flux:icon.arrow-right class="size-4" />
                                        </span>
                                    </div>
                                    <div class="order-1 flex justify-center sm:order-2">
                                        <div class="flex size-40 items-center justify-center rounded-3xl bg-white p-4 shadow-2xl transition duration-500 group-hover:scale-105 sm:size-56">
                                            <img src="{{ $product->displayImageUrl(640) }}" alt="{{ $product->name }}" class="h-full w-full object-contain" loading="lazy" />
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @if ($slideCount > 1)
                    <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2 rounded-full bg-black/25 px-3 py-2 backdrop-blur">
                        @for ($dot = 0; $dot < $slideCount; $dot++)
                            <button type="button" x-on:click="go({{ $dot }})" aria-label="Show slide {{ $dot + 1 }}"
                                class="h-2 rounded-full bg-white transition-all"
                                x-bind:class="index === {{ $dot }} ? 'w-6 opacity-100' : 'w-2 opacity-50 hover:opacity-80'"></button>
                        @endfor
                    </div>
                    <button type="button" x-on:click="prev()" aria-label="Previous slide"
                        class="absolute top-1/2 left-3 z-20 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/35 sm:flex">
                        <flux:icon.chevron-left class="size-5" />
                    </button>
                    <button type="button" x-on:click="next()" aria-label="Next slide"
                        class="absolute top-1/2 right-3 z-20 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/35 sm:flex">
                        <flux:icon.chevron-right class="size-5" />
                    </button>
                @endif
            </div>

            {{-- Offer tiles --}}
            <div class="grid min-w-0 gap-4 sm:grid-cols-2 lg:grid-cols-1">
                <a href="{{ route('shop.index', ['on_sale' => 1]) }}" wire:navigate
                    class="group relative overflow-hidden rounded-3xl bg-zinc-900 p-6 text-white">
                    <div class="pointer-events-none absolute -top-10 -right-10 size-40 rounded-full bg-rose-500/40 blur-2xl transition group-hover:scale-125"></div>
                    <div class="pointer-events-none absolute -bottom-12 -left-6 size-36 rounded-full bg-orange-400/30 blur-2xl"></div>
                    <div class="relative">
                        <p class="text-xs font-bold tracking-widest text-orange-300 uppercase">Mega sale</p>
                        <p class="mt-2 text-4xl font-black">Up to {{ $this->stats['max_discount'] }}% off</p>
                        <p class="mt-1 text-sm text-zinc-300">{{ number_format($this->stats['deals']) }} products on offer</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-white">Shop the sale <flux:icon.arrow-right class="size-4 transition group-hover:translate-x-1" /></span>
                    </div>
                </a>
                <a href="{{ route('shop.index', ['sort' => 'price_asc']) }}" wire:navigate
                    class="group relative overflow-hidden rounded-3xl bg-lime-300 p-6 text-zinc-900">
                    <div class="pointer-events-none absolute -right-8 -bottom-8 size-40 rounded-full bg-white/50 blur-2xl transition group-hover:scale-125"></div>
                    <div class="relative">
                        <p class="text-xs font-bold tracking-widest text-lime-900 uppercase">Budget corner</p>
                        <p class="mt-2 text-3xl font-black">Under KES 2,000</p>
                        <p class="mt-1 text-sm text-lime-950/80">Accessories, cables, batteries and more.</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold">Browse bargains <flux:icon.arrow-right class="size-4 transition group-hover:translate-x-1" /></span>
                    </div>
                </a>
            </div>
        </section>

        {{-- Why shop with us --}}
        <section class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Why shop with us">
            @foreach ([
                ['icon' => 'truck', 'title' => 'Delivered to you', 'text' => 'Anywhere in Kenya', 'tint' => 'bg-teal-50 text-teal-700'],
                ['icon' => 'gift', 'title' => 'Free in Nairobi', 'text' => 'On orders of ' . $money($freeThreshold) . '+', 'tint' => 'bg-orange-50 text-orange-600'],
                ['icon' => 'device-phone-mobile', 'title' => 'Pay with M-Pesa', 'text' => 'Secured by Paystack', 'tint' => 'bg-lime-50 text-lime-700'],
                ['icon' => 'shield-check', 'title' => 'Genuine products', 'text' => number_format($this->stats['products']) . '+ items in stock', 'tint' => 'bg-sky-50 text-sky-700'],
            ] as $perk)
                <div class="flex min-w-0 items-center gap-3 rounded-2xl border border-zinc-200 bg-white p-3 sm:p-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $perk['tint'] }} sm:size-11">
                        <flux:icon :name="$perk['icon']" class="size-5" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-zinc-900">{{ $perk['title'] }}</p>
                        <p class="truncate text-xs text-zinc-500">{{ $perk['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Today's deals with countdown --}}
        @if ($this->todaysDeals->isNotEmpty())
            <div id="todays-deals" class="mt-10 scroll-mt-24 rounded-3xl bg-gradient-to-br from-rose-600 via-red-500 to-orange-500 p-4 sm:p-6">
                <x-shop.carousel title="Today's Deals" icon="fire" icon-class="text-yellow-300" tone="dark" :href="route('shop.index', ['on_sale' => 1])" link-text="All offers">
                    <x-slot:meta>
                        <span class="flex flex-wrap items-center gap-2 text-white/90"
                            x-data="{
                                end: new Date(@js($dealsEndAt)).getTime(),
                                left: '',
                                tick() {
                                    const s = Math.max(0, Math.floor((this.end - Date.now()) / 1000));
                                    const pad = (n) => String(n).padStart(2, '0');
                                    this.left = pad(Math.floor(s / 3600)) + ':' + pad(Math.floor(s % 3600 / 60)) + ':' + pad(s % 60);
                                },
                            }"
                            x-init="tick(); setInterval(() => tick(), 1000)">
                            New picks every day. These end in
                            <span class="rounded-md bg-black/25 px-2 py-0.5 font-mono font-bold text-white tabular-nums" x-text="left">--:--:--</span>
                        </span>
                    </x-slot:meta>

                    @foreach ($this->todaysDeals as $product)
                        <div wire:key="deal-{{ $product->id }}" class="w-[46%] shrink-0 snap-start sm:w-[31%] md:w-[23%] lg:w-[18.5%]">
                            <x-shop.product-card :product="$product" />
                        </div>
                    @endforeach
                </x-shop.carousel>
            </div>
        @endif

        {{-- Categories --}}
        @if ($this->categories !== [])
            <x-shop.carousel class="mt-10" title="Shop by Category" icon="squares-2x2" :href="route('shop.index')" link-text="All products">
                @foreach ($this->categories as $i => $category)
                    <a wire:key="cat-{{ $category['slug'] }}" href="{{ route('shop.category', $category['slug']) }}" wire:navigate
                        class="group relative flex w-[42%] shrink-0 snap-start flex-col overflow-hidden rounded-2xl bg-gradient-to-br {{ $categoryTints[$i % count($categoryTints)] }} p-3 transition hover:-translate-y-1 hover:shadow-lg sm:w-[28%] md:w-[22%] lg:w-[15.5%]">
                        <span class="flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-white/70 p-3">
                            @if ($category['image'])
                                <img src="{{ $category['image'] }}" alt="" loading="lazy" class="h-full w-full object-contain transition duration-300 group-hover:scale-110" />
                            @else
                                <flux:icon.tag class="size-10 text-zinc-400" />
                            @endif
                        </span>
                        <span class="mt-3 line-clamp-1 text-sm font-bold text-zinc-900">{{ $category['name'] }}</span>
                        <span class="text-xs text-zinc-600">{{ number_format($category['count']) }} items</span>
                        @if ($category['max_discount'] >= 10)
                            <span class="absolute top-2 right-2 rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">Up to {{ $category['max_discount'] }}% off</span>
                        @endif
                    </a>
                @endforeach
            </x-shop.carousel>
        @endif

        {{-- Biggest savings --}}
        @if ($this->biggestSavings->isNotEmpty())
            <x-shop.carousel class="mt-10" title="Biggest Savings" subtitle="The most shillings off, right now." icon="banknotes" icon-class="text-emerald-600" :href="route('shop.index', ['on_sale' => 1])">
                @foreach ($this->biggestSavings as $product)
                    <div wire:key="save-{{ $product->id }}" class="relative w-[46%] shrink-0 snap-start sm:w-[31%] md:w-[23%] lg:w-[18.5%]">
                        <span class="absolute -top-2 right-2 z-20 rounded-full bg-emerald-600 px-2 py-0.5 text-[11px] font-bold text-white shadow">Save {{ $money((float) $product->regular_price - (float) $product->price) }}</span>
                        <x-shop.product-card :product="$product" />
                    </div>
                @endforeach
            </x-shop.carousel>
        @endif

        {{-- Category offer banners --}}
        @if ($spotlightCategories->isNotEmpty())
            <section class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($spotlightCategories as $i => $category)
                    <a href="{{ route('shop.category', $category['slug']) }}" wire:navigate
                        @class([
                            'group relative flex min-h-44 items-center overflow-hidden rounded-3xl p-6 text-white',
                            'bg-gradient-to-r from-indigo-700 to-sky-500' => $i === 0,
                            'bg-gradient-to-r from-fuchsia-700 to-rose-500' => $i === 1,
                        ])>
                        <div class="relative z-10 max-w-[60%]">
                            <p class="text-xs font-bold tracking-widest uppercase opacity-80">Category offer</p>
                            <p class="mt-1 text-2xl font-black sm:text-3xl">{{ $category['name'] }}</p>
                            <p class="mt-1 text-sm font-semibold">Up to {{ $category['max_discount'] }}% off · {{ number_format($category['count']) }} items</p>
                            <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-zinc-900">Shop now <flux:icon.arrow-right class="size-4" /></span>
                        </div>
                        @if ($category['image'])
                            <div class="absolute top-1/2 -right-4 flex size-44 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 p-6 shadow-2xl transition duration-500 group-hover:scale-110 group-hover:rotate-3 sm:right-4">
                                <img src="{{ $category['image'] }}" alt="" loading="lazy" class="h-full w-full object-contain" />
                            </div>
                        @endif
                    </a>
                @endforeach
            </section>
        @endif

        {{-- Brands strip --}}
        @if ($this->brands !== [])
            <section class="mt-10 overflow-hidden rounded-3xl border border-zinc-200 bg-white py-6">
                <h2 class="mb-4 px-6 text-center text-sm font-bold tracking-widest text-zinc-500 uppercase">Top brands in store</h2>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-white to-transparent"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-white to-transparent"></div>
                    <div class="flex w-max animate-marquee [--marquee-duration:50s]">
                        @foreach ([0, 1] as $copy)
                            <div class="flex shrink-0 gap-3 pr-3" @if ($copy) aria-hidden="true" @endif>
                                @foreach ($this->brands as $brand)
                                    <a href="{{ route('shop.brand', $brand['slug']) }}" wire:navigate @if ($copy) tabindex="-1" @endif
                                        class="flex items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-5 py-2.5 text-sm font-bold whitespace-nowrap text-zinc-800 transition hover:border-teal-500 hover:bg-teal-50 hover:text-teal-800">
                                        {{ $brand['name'] }}
                                        <span class="text-xs font-medium text-zinc-400">{{ number_format($brand['count']) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Budget picks --}}
        @if ($this->budgetPicks->isNotEmpty())
            <x-shop.carousel class="mt-10" title="Under KES 2,000" subtitle="Great value picks for every budget." icon="sparkles" icon-class="text-lime-500" :href="route('shop.index', ['sort' => 'price_asc'])">
                @foreach ($this->budgetPicks as $product)
                    <div wire:key="budget-{{ $product->id }}" class="w-[46%] shrink-0 snap-start sm:w-[31%] md:w-[23%] lg:w-[18.5%]">
                        <x-shop.product-card :product="$product" />
                    </div>
                @endforeach
            </x-shop.carousel>
        @endif

        {{-- New arrivals --}}
        @if ($this->newArrivals->isNotEmpty())
            <x-shop.carousel class="mt-10" title="New Arrivals" subtitle="Fresh in the catalogue." icon="rocket-launch" icon-class="text-violet-600" :href="route('shop.index', ['sort' => 'latest'])">
                @foreach ($this->newArrivals as $product)
                    <div wire:key="new-{{ $product->id }}" class="w-[46%] shrink-0 snap-start sm:w-[31%] md:w-[23%] lg:w-[18.5%]">
                        <x-shop.product-card :product="$product" />
                    </div>
                @endforeach
            </x-shop.carousel>
        @endif

        {{-- Closing call to action --}}
        <section class="mt-12 mb-4 overflow-hidden rounded-3xl bg-zinc-900 p-6 text-white sm:p-10">
            <div class="grid items-center gap-6 md:grid-cols-3">
                <div class="md:col-span-2">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Order online. We deliver to your door.</h2>
                    <p class="mt-2 max-w-xl text-sm text-zinc-300">{{ Shipping::summary() }}</p>
                </div>
                <div class="flex flex-wrap gap-3 md:justify-end">
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" wire:navigate class="inline-flex items-center gap-2 rounded-full bg-lime-400 px-5 py-3 text-sm font-bold text-zinc-900 hover:bg-lime-300">
                        <flux:icon.fire class="size-4" /> Shop deals
                    </a>
                    <a href="{{ route('delivery') }}" wire:navigate class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-3 text-sm font-bold hover:bg-white/10">
                        Delivery info
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
