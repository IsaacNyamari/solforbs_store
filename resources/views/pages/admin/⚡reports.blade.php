<?php

use App\Services\Admin\SalesReport;
use Carbon\CarbonImmutable;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Sales Reports')] class extends Component {
    public const PRESETS = [
        'today' => 'Today',
        '7d' => '7 days',
        '30d' => '30 days',
        '90d' => '90 days',
        'month' => 'This month',
        'last_month' => 'Last month',
        'year' => 'This year',
    ];

    #[Url(as: 'from')]
    public string $from = '';

    #[Url(as: 'to')]
    public string $to = '';

    public function mount(): void
    {
        [$from, $to] = $this->range();
        $this->from = $from->toDateString();
        $this->to = $to->toDateString();
    }

    public function preset(string $preset): void
    {
        [$from, $to] = $this->presetDates($preset);
        $this->from = $from->toDateString();
        $this->to = $to->toDateString();
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private function presetDates(string $preset): array
    {
        $today = CarbonImmutable::today();

        return match ($preset) {
            'today' => [$today, $today],
            '7d' => [$today->subDays(6), $today],
            '90d' => [$today->subDays(89), $today],
            'month' => [$today->startOfMonth(), $today],
            'last_month' => [$today->subMonthNoOverflow()->startOfMonth(), $today->subMonthNoOverflow()->endOfMonth()->startOfDay()],
            'year' => [$today->startOfYear(), $today],
            default => [$today->subDays(29), $today],
        };
    }

    /**
     * The chosen dates, tolerating blank, malformed or reversed input.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private function range(): array
    {
        [$defaultFrom, $defaultTo] = $this->presetDates('30d');
        $parse = fn (string $date, CarbonImmutable $default) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? CarbonImmutable::parse($date) : $default;

        $from = $parse($this->from, $defaultFrom);
        $to = $parse($this->to, $defaultTo);

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from->startOfDay(), $to->endOfDay()];
    }

    public function with(SalesReport $report): array
    {
        [$from, $to] = $this->range();

        $active = null;

        foreach (array_keys(self::PRESETS) as $preset) {
            [$start, $end] = $this->presetDates($preset);

            if ($start->isSameDay($from) && $end->isSameDay($to)) {
                $active = $preset;
                break;
            }
        }

        return [
            ...$report->build($from, $to),
            'presets' => self::PRESETS,
            'activePreset' => $active,
            'period' => $from->format('d M Y').' to '.$to->format('d M Y'),
        ];
    }
};
?>

@php
    $money = fn (float|int $amount) => (round((float) $amount) < 0 ? '-' : '') . 'KES ' . number_format(abs((float) $amount), 0);
    $seriesMax = max(1, collect($series)->max('gross'));
    $hourMax = max(1, collect($hours)->max('value'));
    $salesRows = fn (array $rows) => array_map(fn (array $row) => [...$row, 'display' => $money($row['value']) . ' · ' . $row['quantity']], $rows);
    $countRows = fn ($counts, ?int $total = null) => collect($counts)->map(fn ($count, $label) => [
        'label' => ucfirst(str_replace('_', ' ', $label)),
        'value' => $count,
        'display' => $count . ' (' . round($count / max(1, collect($counts)->sum()) * 100) . '%)',
    ])->values()->all();
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Sales Reports</h1>
            <p class="text-xs text-zinc-500">{{ $period }} &middot; compared with the {{ $days }} {{ Str::plural('day', $days) }} before</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-sm">
            <livewire:export-menu dataset="analytics" :from="$from" :to="$to" :key="'export-' . $from . $to" />
            <input type="date" wire:model.live="from" aria-label="From date"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <span class="text-zinc-400">to</span>
            <input type="date" wire:model.live="to" aria-label="To date"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
        </div>
    </div>

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ($presets as $key => $label)
            <button type="button" wire:click="preset('{{ $key }}')" aria-pressed="{{ $activePreset === $key ? 'true' : 'false' }}"
                class="rounded-lg border px-3 py-1.5 text-sm font-medium {{ $activePreset === $key ? 'border-teal-600 bg-teal-600 text-white' : 'border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="space-y-6 transition-opacity" wire:loading.class="opacity-60">
        {{-- Headline figures --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                'gross' => ['Gross sales', true, false],
                'refunded' => ['Refunded', true, true],
                'fees' => ['Paystack fees', true, true],
                'net' => ['Net revenue', true, false],
                'orders' => ['Paid orders', false, false],
                'average' => ['Average order', true, false],
                'items' => ['Items sold', false, false],
                'new_customers' => ['New accounts', false, false],
            ] as $key => [$label, $isMoney, $lowerIsBetter])
                @php
                    $kpi = $kpis[$key];
                @endphp
                <div class="rounded-xl border p-4 {{ $key === 'net' ? 'border-teal-200 bg-teal-50' : 'border-zinc-200 bg-white' }}">
                    <p class="text-xs font-medium text-zinc-500 uppercase">{{ $label }}</p>
                    <p class="mt-1 text-xl font-bold text-zinc-900">{{ $isMoney ? $money($kpi['value']) : number_format($kpi['value']) }}</p>
                    <p class="mt-1 text-xs">
                        @if ($kpi['change'] === null)
                            <span class="text-zinc-400">No earlier data</span>
                        @else
                            <span class="font-semibold {{ ($kpi['change'] >= 0) !== $lowerIsBetter ? 'text-green-700' : 'text-red-600' }}">
                                {{ $kpi['change'] >= 0 ? '▲' : '▼' }} {{ abs($kpi['change']) }}%
                            </span>
                        @endif
                    </p>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-zinc-500">
            Net revenue is gross sales less processed refunds and Paystack fees.
            Delivery fees on these orders: <strong>{{ $money($kpis['delivery_fees']['value']) }}</strong>.
            @if ($openRefunds > 0)
                Refunds still awaiting Paystack (all dates): <strong>{{ $money($openRefunds) }}</strong>.
            @endif
        </p>

        {{-- Sales over time --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Sales by {{ $monthly ? 'month' : 'day' }}</h2>

            @if ($kpis['gross']['value'] > 0)
                <div class="flex h-48 items-end gap-0.5" role="img" aria-label="Gross sales by {{ $monthly ? 'month' : 'day' }}">
                    @foreach ($series as $point)
                        <div class="group flex h-full flex-1 items-end" title="{{ $point['label'] }}: {{ $money($point['gross']) }} from {{ $point['orders'] }} {{ Str::plural('order', $point['orders']) }}">
                            <div class="w-full rounded-t {{ $point['gross'] > 0 ? 'bg-teal-500 group-hover:bg-teal-600' : 'bg-zinc-100' }}"
                                style="height: {{ max(2, $point['gross'] / $seriesMax * 100) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex justify-between text-[10px] text-zinc-400">
                    <span>{{ $series[0]['label'] }}</span>
                    <span>{{ $series[count($series) - 1]['label'] }}</span>
                </div>
            @else
                <p class="py-10 text-center text-sm text-zinc-400">No paid orders in this date range.</p>
            @endif
        </div>

        {{-- Products --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Top products</h2>

            @if ($products->isEmpty())
                <p class="py-6 text-center text-sm text-zinc-400">No sales data for this period.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs tracking-wide text-zinc-500 uppercase">
                            <tr>
                                <th class="py-2">Product</th>
                                <th class="py-2 text-right">Sold</th>
                                <th class="py-2 text-right">Revenue</th>
                                <th class="py-2 text-right">In stock now</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach ($products as $product)
                                <tr>
                                    <td class="max-w-[320px] truncate py-2 text-zinc-700">
                                        @if ($product->product_id)
                                            <a href="{{ route('admin.products.edit', $product->product_id) }}" wire:navigate class="hover:text-teal-700 hover:underline">{{ $product->name }}</a>
                                        @else
                                            {{ $product->name }}
                                        @endif
                                    </td>
                                    <td class="py-2 text-right text-zinc-600">{{ (int) $product->quantity }}</td>
                                    <td class="py-2 text-right font-medium text-zinc-900">{{ $money((float) $product->revenue) }}</td>
                                    <td class="py-2 text-right {{ $product->stock !== null && $product->stock <= 5 ? 'font-semibold text-red-600' : 'text-zinc-600' }}">{{ $product->stock ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-admin.report-bars title="Sales by category (amount · items)" :rows="$salesRows($categories)" />
            <x-admin.report-bars title="Sales by brand (amount · items)" :rows="$salesRows($brands)" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <x-admin.report-bars title="Payment methods" :rows="$salesRows($channels)" />
            <x-admin.report-bars title="Checkout outcomes" :rows="$countRows($checkouts)" empty="No checkouts in this period." />
            <x-admin.report-bars title="Paid orders by status" :rows="$countRows($statuses)" empty="No orders in this period." />
        </div>

        {{-- When customers buy --}}
        <div class="grid gap-6 lg:grid-cols-3">
            <x-admin.report-bars title="Orders by weekday"
                :rows="$kpis['orders']['value'] > 0 ? array_map(fn (array $day) => [...$day, 'display' => (string) $day['value']], $weekdays) : []" />

            <div class="rounded-xl border border-zinc-200 bg-white p-5 lg:col-span-2">
                <h2 class="mb-4 font-bold text-zinc-900">Orders by hour <span class="text-sm font-normal text-zinc-400">(Nairobi time)</span></h2>

                @if ($kpis['orders']['value'] > 0)
                    <div class="flex h-40 items-end gap-0.5">
                        @foreach ($hours as $hour)
                            <div class="flex h-full flex-1 items-end" title="{{ $hour['label'] }}:00 — {{ $hour['value'] }} {{ Str::plural('order', $hour['value']) }}">
                                <div class="w-full rounded-t {{ $hour['value'] > 0 ? 'bg-teal-500' : 'bg-zinc-100' }}"
                                    style="height: {{ max(2, $hour['value'] / $hourMax * 100) }}%"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex justify-between text-[10px] text-zinc-400">
                        <span>00:00</span><span>06:00</span><span>12:00</span><span>18:00</span><span>23:00</span>
                    </div>
                @else
                    <p class="py-6 text-center text-sm text-zinc-400">No sales in this period.</p>
                @endif
            </div>
        </div>

        {{-- Customers --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="font-bold text-zinc-900">Top customers</h2>
                <p class="text-sm text-zinc-500">{{ $customers['total'] }} {{ Str::plural('buyer', $customers['total']) }}, {{ $customers['returning'] }} returning</p>
            </div>

            @if ($customers['top'] === [])
                <p class="py-6 text-center text-sm text-zinc-400">No buyers in this period.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs tracking-wide text-zinc-500 uppercase">
                            <tr>
                                <th class="py-2">Customer</th>
                                <th class="py-2">Email</th>
                                <th class="py-2 text-right">Orders</th>
                                <th class="py-2 text-right">Spent</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach ($customers['top'] as $customer)
                                <tr>
                                    <td class="py-2 text-zinc-700">{{ $customer['name'] }}</td>
                                    <td class="py-2 text-zinc-500">{{ $customer['email'] }}</td>
                                    <td class="py-2 text-right text-zinc-600">{{ $customer['orders'] }}</td>
                                    <td class="py-2 text-right font-medium text-zinc-900">{{ $money($customer['spent']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Refunds --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Recent refunds</h2>

            @if ($refunds->isEmpty())
                <p class="py-6 text-center text-sm text-zinc-400">No refunds requested in this period.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs tracking-wide text-zinc-500 uppercase">
                            <tr>
                                <th class="py-2">Order</th>
                                <th class="py-2">Requested</th>
                                <th class="py-2">Status</th>
                                <th class="py-2 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach ($refunds as $refund)
                                <tr>
                                    <td class="py-2"><a href="{{ route('admin.orders.show', $refund->order) }}" wire:navigate class="text-teal-700 hover:underline">{{ $refund->order->order_number }}</a></td>
                                    <td class="py-2 text-zinc-500">{{ $refund->created_at->format('d M Y') }}</td>
                                    <td class="py-2"><x-shop.status-badge :status="$refund->status" /></td>
                                    <td class="py-2 text-right font-medium text-zinc-900">{{ $money($refund->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
