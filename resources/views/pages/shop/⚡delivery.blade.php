<?php

use App\Models\Category;
use App\Support\Shipping;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Delivery Information')] class extends Component {
    public ?string $area = null;

    /**
     * @var array{name: string, county?: string, intro?: ?string, delivery_estimate?: ?string, pickup?: ?string}|null
     */
    public ?array $serviceArea = null;

    public function mount(?string $area = null): void
    {
        if ($area !== null) {
            $this->serviceArea = Shipping::serviceAreas()[$area] ?? abort(404);
            $this->area = $area;
        }
    }

    #[Computed]
    public function popularCategories()
    {
        return Category::query()->whereHas('products', fn ($query) => $query->active())->withCount('products')->orderByDesc('products_count')->limit(8)->get();
    }
};
?>

<div>
    @php
        $areas = Shipping::serviceAreas();
        $currency = config('shop.currency');
        $areaName = $serviceArea['name'] ?? null;
        $hasIntro = filled($serviceArea['intro'] ?? null);
    @endphp

    <x-seo.meta
        :title="$areaName ? 'Electronics Delivery to ' . $areaName : 'Delivery Information - Shipping Across Kenya'"
        :description="$areaName
            ? 'Order electronics and gadgets online for delivery to ' . $areaName . '. ' . Shipping::summary()
            : Shipping::summary() . ' See delivery fees and how ordering works at ' . config('app.name') . '.'"
        :canonical="$area ? route('delivery.area', $area) : route('delivery')"
        :robots="$area && ! $hasIntro ? 'noindex, follow' : null"
        :json-ld="[\App\Support\StructuredData::breadcrumbs(array_values(array_filter([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Delivery', 'url' => route('delivery')],
            $area ? ['name' => $areaName, 'url' => route('delivery.area', $area)] : null,
        ])))]" />

    <div class="mx-auto max-w-3xl px-4 py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            <a href="{{ route('home') }}" wire:navigate class="hover:text-teal-700">Home</a>
            <span class="mx-1">/</span>
            @if ($area)
                <a href="{{ route('delivery') }}" wire:navigate class="hover:text-teal-700">Delivery</a>
                <span class="mx-1">/</span>
                <span class="text-zinc-700" aria-current="page">{{ $areaName }}</span>
            @else
                <span class="text-zinc-700" aria-current="page">Delivery</span>
            @endif
        </nav>

        <h1 class="mb-4 text-2xl font-bold text-zinc-900">
            {{ $areaName ? 'Delivery to ' . $areaName : 'Delivery Information' }}
        </h1>

        @if ($hasIntro)
            <p class="mb-6 text-zinc-600">{{ $serviceArea['intro'] }}</p>
        @endif

        <div class="mb-6 flex items-start gap-3 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm text-teal-900">
            <flux:icon.truck class="size-5 shrink-0 text-teal-700" />
            <p><strong>Online orders, delivered to you.</strong> {{ Shipping::onlineOnlyNotice() }}</p>
        </div>

        <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 text-lg font-semibold text-zinc-900">Delivery fees</h2>
            <dl class="grid gap-2 text-sm text-zinc-600 sm:grid-cols-2">
                @foreach (Shipping::zones() as $zone)
                    <div>
                        <dt class="font-medium text-zinc-800">{{ $zone['label'] }}</dt>
                        <dd>
                            {{ $zone['fee'] > 0 ? $currency . ' ' . number_format($zone['fee'], 0) : 'Free' }}
                            @if ($zone['free_over_threshold'] && $zone['fee'] > 0)
                                &middot; <strong class="text-teal-700">free on orders of {{ $currency }} {{ number_format(Shipping::freeThreshold(), 0) }} or more</strong>
                            @endif
                        </dd>
                    </div>
                @endforeach
                @if (filled($serviceArea['delivery_estimate'] ?? null))
                    <div>
                        <dt class="font-medium text-zinc-800">Estimated delivery time</dt>
                        <dd>{{ $serviceArea['delivery_estimate'] }}</dd>
                    </div>
                @endif
            </dl>
            <p class="mt-3 text-sm text-zinc-500">
                Choose your delivery area at checkout to see the fee. At checkout you pay only for the products, securely through Paystack;
                the delivery fee is paid on delivery. All prices are in Kenya Shillings ({{ $currency }}).
            </p>
        </section>

        @if (! $area && $areas !== [])
            <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 text-lg font-semibold text-zinc-900">Delivery areas</h2>
                <ul class="flex flex-wrap gap-2 text-sm">
                    @foreach ($areas as $slug => $serviceAreaItem)
                        <li>
                            <a href="{{ route('delivery.area', $slug) }}" wire:navigate
                                class="inline-block rounded-full border border-zinc-200 px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">{{ $serviceAreaItem['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 text-lg font-semibold text-zinc-900">Need help with an order?</h2>
            <p class="text-sm text-zinc-600">
                Questions about delivery to your town? <a href="{{ route('contact') }}" wire:navigate class="text-teal-700 hover:underline">Contact us</a>
                and our team will get back to you.
            </p>
        </section>

        @if ($this->popularCategories->isNotEmpty())
            <section>
                <h2 class="mb-3 text-lg font-semibold text-zinc-900">Popular categories</h2>
                <ul class="flex flex-wrap gap-2 text-sm">
                    @foreach ($this->popularCategories as $category)
                        <li>
                            <a href="{{ route('shop.category', $category->slug) }}" wire:navigate
                                class="inline-block rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">{{ $category->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</div>
