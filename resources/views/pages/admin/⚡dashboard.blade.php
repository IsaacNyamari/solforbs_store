<?php

use App\Models\Order;
use App\Services\Admin\DashboardMetrics;
use App\Services\Assistant\ShoppingAssistant;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Admin Dashboard')] class extends Component {
    #[Url(as: 'period')]
    public string $period = '30d';

    public bool $assistantEnabled = true;

    public function mount(): void
    {
        $this->assistantEnabled = ShoppingAssistant::isEnabled();
    }

    /**
     * Shows or hides the storefront shopping assistant for all shoppers.
     */
    public function updatedAssistantEnabled(bool $enabled): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        ShoppingAssistant::setEnabled($enabled);

        Flux::toast(
            variant: $enabled ? 'success' : 'warning',
            text: $enabled ? 'Shopping assistant turned on. Shoppers will see it on their next page.' : 'Shopping assistant turned off. It is hidden from the store.',
        );
    }

    public function updatedPeriod(): void
    {
        if (! array_key_exists($this->period, DashboardMetrics::PERIODS)) {
            $this->period = '30d';
        }
    }

    /**
     * Re-renders when a new paid order arrives (live admin alerts).
     */
    #[On('order-paid')]
    public function refreshOnNewOrder(): void {}

    public function with(DashboardMetrics $metrics): array
    {
        $this->updatedPeriod();

        $series = $metrics->revenueSeries($this->period);
        $kpis = $metrics->kpis($this->period);

        return [
            'periods' => DashboardMetrics::PERIODS,
            'kpis' => $kpis,
            'totalOrders' => $kpis['orders']['value'],
            'series' => $series,
            'seriesMax' => max(1, max(array_column($series, 'value') ?: [0])),
            'topProducts' => $metrics->topProducts($this->period),
            'attention' => $metrics->attention(),
            'health' => $metrics->health(),
            'recentOrders' => Order::query()->paid()->latest('paid_at')->limit(8)->get(),
            'generatedAt' => now(),
        ];
    }
};
?>

@php
    $money = fn (float|int $amount) => 'KES ' . number_format((float) $amount, 0);
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Dashboard</h1>
            <p class="text-xs text-zinc-500">Paid orders only &middot; updated {{ $generatedAt->format('H:i') }}</p>
        </div>

        <div class="flex items-center gap-2">
            <div class="flex rounded-lg border border-zinc-200 bg-white p-0.5" role="tablist" aria-label="Period">
                @foreach ($periods as $key => $label)
                    <button type="button" role="tab" aria-selected="{{ $period === $key ? 'true' : 'false' }}"
                        wire:click="$set('period', '{{ $key }}')"
                        class="rounded-md px-3 py-1.5 text-sm font-medium {{ $period === $key ? 'bg-teal-600 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
            <button type="button" wire:click="$refresh" aria-label="Refresh dashboard"
                class="rounded-lg border border-zinc-200 bg-white p-2 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800">
                <flux:icon.arrow-path class="size-4" wire:loading.class="animate-spin" />
            </button>
        </div>
    </div>

    {{-- Shopping assistant switch --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border p-4 {{ $assistantEnabled ? 'border-teal-200 bg-teal-50' : 'border-zinc-200 bg-white' }}">
        <div class="flex items-center gap-3">
            <span class="flex size-10 items-center justify-center rounded-full {{ $assistantEnabled ? 'bg-teal-600 text-white' : 'bg-zinc-200 text-zinc-500' }}">
                <flux:icon.chat-bubble-left-right class="size-5" />
            </span>
            <div>
                <p class="font-semibold text-zinc-900">Shopping assistant</p>
                <p class="text-sm {{ $assistantEnabled ? 'text-teal-800' : 'text-zinc-500' }}">
                    {{ $assistantEnabled ? 'On: shoppers see the "Find a product" chat on every store page.' : 'Off: the chat is hidden from the store.' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span wire:loading wire:target="assistantEnabled" class="text-xs text-zinc-500">Saving…</span>
            <flux:switch wire:model.live="assistantEnabled" aria-label="Turn the shopping assistant on or off" />
        </div>
    </div>

    <div wire:loading.class="opacity-60" wire:target="period,$refresh" class="space-y-6 transition-opacity">
        {{-- KPIs --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
            @foreach ([
                'revenue' => ['Revenue', true],
                'orders' => ['Paid orders', false],
                'average_order' => ['Average order', true],
                'new_customers' => ['New customers', false],
            ] as $key => [$label, $isMoney])
                @php
                    $kpi = $kpis[$key];
                @endphp
                <div class="rounded-xl border border-zinc-200 bg-white p-4">
                    <p class="text-xs font-medium text-zinc-500 uppercase">{{ $label }}</p>
                    <p class="mt-1 text-xl font-bold text-zinc-900">{{ $isMoney ? $money($kpi['value']) : number_format($kpi['value']) }}</p>
                    <p class="mt-1 text-xs">
                        @if ($kpi['change'] === null)
                            <span class="text-zinc-400">No earlier data to compare</span>
                        @else
                            <span class="{{ $kpi['change'] >= 0 ? 'text-green-700' : 'text-red-600' }} font-semibold">
                                {{ $kpi['change'] >= 0 ? '▲' : '▼' }} {{ abs($kpi['change']) }}%
                            </span>
                            <span class="text-zinc-400">vs previous {{ strtolower($periods[$period]) }}</span>
                        @endif
                    </p>
                </div>
            @endforeach

            @php
                $payments = $kpis['payment_success'];
            @endphp
            <div class="col-span-2 rounded-xl border border-zinc-200 bg-white p-4 lg:col-span-1">
                <p class="text-xs font-medium text-zinc-500 uppercase">Payment success</p>
                <p class="mt-1 text-xl font-bold {{ $payments['rate'] !== null && $payments['rate'] < 50 ? 'text-red-600' : 'text-zinc-900' }}">
                    {{ $payments['rate'] !== null ? $payments['rate'] . '%' : '—' }}
                </p>
                <p class="mt-1 text-xs text-zinc-400">{{ $payments['paid'] }} of {{ $payments['settled'] }} M-Pesa checkouts paid</p>
            </div>
        </div>

        {{-- Revenue chart + attention --}}
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 lg:col-span-2">
                <div class="mb-4 flex items-baseline justify-between">
                    <h2 class="font-bold text-zinc-900">Revenue</h2>
                    <a href="{{ route('admin.reports') }}" wire:navigate class="text-sm font-medium text-teal-700 hover:underline">Full reports</a>
                </div>
                @if ($kpis['revenue']['value'] > 0)
                    <div class="flex h-44 items-end gap-0.5" role="img" aria-label="Revenue by {{ $period === 'today' ? 'hour' : 'day' }}">
                        @foreach ($series as $point)
                            <div class="group relative flex h-full flex-1 items-end" title="{{ $point['label'] }}: {{ $money($point['value']) }}">
                                <div class="w-full rounded-t {{ $point['value'] > 0 ? 'bg-teal-500 group-hover:bg-teal-600' : 'bg-zinc-100' }}"
                                    style="height: {{ max(2, $point['value'] / $seriesMax * 100) }}%"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex justify-between text-[10px] text-zinc-400">
                        <span>{{ $series[0]['label'] ?? '' }}</span>
                        <span>{{ end($series)['label'] ?? '' }}</span>
                    </div>
                @else
                    <div class="flex h-44 flex-col items-center justify-center rounded-lg bg-zinc-50 text-sm text-zinc-400">
                        <flux:icon.chart-bar class="mb-2 size-8 text-zinc-300" />
                        No paid orders in this period yet.
                    </div>
                @endif
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Needs attention</h2>
                @forelse ($attention as $item)
                    @php
                        $toneClass = match ($item['tone']) {
                            'red' => 'bg-red-100 text-red-700',
                            'amber' => 'bg-amber-100 text-amber-800',
                            'blue' => 'bg-blue-100 text-blue-700',
                            default => 'bg-zinc-100 text-zinc-700',
                        };
                    @endphp
                    <div class="flex items-center justify-between gap-3 border-b border-zinc-100 py-2.5 text-sm last:border-0">
                        @if ($item['url'])
                            <a href="{{ $item['url'] }}" wire:navigate class="text-zinc-700 hover:text-teal-700 hover:underline">{{ $item['label'] }}</a>
                        @else
                            <span class="text-zinc-700">{{ $item['label'] }}</span>
                        @endif
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold {{ $toneClass }}">{{ number_format($item['count']) }}</span>
                    </div>
                @empty
                    <div class="flex flex-col items-center py-6 text-center text-sm text-zinc-500">
                        <flux:icon.check-circle class="mb-2 size-8 text-green-500" />
                        All clear. Nothing needs your attention.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Best sellers + store health --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Best sellers <span class="text-sm font-normal text-zinc-400">({{ strtolower($periods[$period]) }})</span></h2>
                @forelse ($topProducts as $index => $top)
                    <div class="flex items-center gap-3 border-b border-zinc-100 py-2.5 text-sm last:border-0">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-xs font-bold text-zinc-600">{{ $index + 1 }}</span>
                        <span class="min-w-0 flex-1 truncate">
                            @if ($top['product_id'])
                                <a href="{{ route('admin.products.edit', $top['product_id']) }}" wire:navigate class="text-zinc-800 hover:text-teal-700 hover:underline">{{ $top['name'] }}</a>
                            @else
                                <span class="text-zinc-800">{{ $top['name'] }}</span>
                            @endif
                        </span>
                        <span class="shrink-0 text-xs text-zinc-500">{{ $top['quantity'] }} sold</span>
                        <span class="w-24 shrink-0 text-right font-medium text-zinc-900">{{ $money($top['revenue']) }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-zinc-400">No sales in this period yet.</p>
                @endforelse
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Store health</h2>
                <ul class="space-y-2.5">
                    @foreach ($health as $check)
                        <li class="flex items-start gap-3 text-sm">
                            @if ($check['status'] === 'ok')
                                <flux:icon.check-circle class="mt-0.5 size-5 shrink-0 text-green-600" />
                            @elseif ($check['status'] === 'warn')
                                <flux:icon.exclamation-triangle class="mt-0.5 size-5 shrink-0 text-amber-500" />
                            @else
                                <flux:icon.x-circle class="mt-0.5 size-5 shrink-0 text-red-600" />
                            @endif
                            <span class="min-w-0">
                                @if ($check['url'])
                                    <a href="{{ $check['url'] }}" wire:navigate class="font-medium text-zinc-900 hover:text-teal-700 hover:underline">{{ $check['label'] }}</a>
                                @else
                                    <span class="font-medium text-zinc-900">{{ $check['label'] }}</span>
                                @endif
                                <span class="block text-xs text-zinc-500">{{ $check['detail'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Recent orders --}}
        <div class="rounded-xl border border-zinc-200 bg-white">
            <div class="flex items-center justify-between border-b border-zinc-200 p-5">
                <h2 class="font-bold text-zinc-900">Recent paid orders</h2>
                <a href="{{ route('admin.orders.index') }}" wire:navigate
                    class="text-sm font-medium text-teal-700 hover:underline">View all ({{ number_format($totalOrders) }} this period)</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Order</th>
                            <th class="px-5 py-3">Customer</th>
                            <th class="px-5 py-3">Paid</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-zinc-50">
                                <td class="px-5 py-3 font-medium text-zinc-900">{{ $order->order_number }}</td>
                                <td class="px-5 py-3 text-zinc-600">{{ $order->customer_name }}</td>
                                <td class="px-5 py-3 text-zinc-500" title="{{ $order->paid_at?->format('d M Y H:i') }}">{{ $order->paid_at?->diffForHumans() }}</td>
                                <td class="px-5 py-3"><x-shop.status-badge :status="$order->status" /></td>
                                <td class="px-5 py-3 text-right font-medium text-zinc-900">{{ $money($order->total) }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" wire:navigate
                                        class="font-medium text-teal-700 hover:underline">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-zinc-400">No paid orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
