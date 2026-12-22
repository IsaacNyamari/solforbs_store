<?php

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Sales Reports')] class extends Component {
    #[Url(as: 'from')]
    public string $from = '';

    #[Url(as: 'to')]
    public string $to = '';

    public function mount(): void
    {
        $this->from = $this->from !== '' ? $this->from : now()->subDays(29)->toDateString();
        $this->to = $this->to !== '' ? $this->to : now()->toDateString();
    }

    public function with(): array
    {
        $start = Carbon::parse($this->from)->startOfDay();
        $end = Carbon::parse($this->to)->endOfDay();

        $paidOrders = Order::query()
            ->paid()
            ->whereBetween('paid_at', [$start, $end]);

        $revenue = (clone $paidOrders)->sum('total');
        $orderCount = (clone $paidOrders)->count();
        $averageOrderValue = $orderCount > 0 ? $revenue / $orderCount : 0;

        $dailyRevenue = (clone $paidOrders)->selectRaw('DATE(paid_at) as day, SUM(total) as total')->groupBy('day')->orderBy('day')->pluck('total', 'day');

        $chart = collect(Carbon::parse($start)->toPeriod($end, '1 day'))->map(
            fn(Carbon $date) => [
                'label' => $date->format('d M'),
                'value' => (float) ($dailyRevenue[$date->toDateString()] ?? 0),
            ],
        );

        $maxDaily = max(1, $chart->max('value'));

        $topProducts = OrderItem::query()->selectRaw('product_name, SUM(quantity) as qty_sold, SUM(subtotal) as revenue')->whereHas('order', fn($q) => $q->paid()->whereBetween('paid_at', [$start, $end]))->groupBy('product_name')->orderByDesc('qty_sold')->limit(8)->get();

        $statusBreakdown = Order::query()
            ->paid()
            ->whereBetween('paid_at', [$start, $end])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'averageOrderValue' => $averageOrderValue,
            'chart' => $chart,
            'maxDaily' => $maxDaily,
            'topProducts' => $topProducts,
            'statusBreakdown' => $statusBreakdown,
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Sales Reports</h1>

        <div class="flex items-center gap-2 text-sm">
            <livewire:export-menu dataset="analytics" :from="$from" :to="$to" :key="'export-' . $from . $to" />
            <input type="date" wire:model.live="from"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <span class="text-zinc-400">to</span>
            <input type="date" wire:model.live="to"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
        </div>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Revenue</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900">KES {{ number_format($revenue, 0) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Paid Orders</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900">{{ number_format($orderCount) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Average Order Value</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900">KES {{ number_format($averageOrderValue, 0) }}</p>
        </div>
    </div>

    <div class="mb-8 rounded-xl border border-zinc-200 bg-white p-5">
        <h2 class="mb-4 font-bold text-zinc-900">Revenue Over Time</h2>

        @if ($chart->sum('value') > 0)
            <div class="flex h-48 items-end gap-1 overflow-x-auto">
                @foreach ($chart as $point)
                    <div class="flex min-w-[20px] flex-1 flex-col items-center gap-1"
                        title="{{ $point['label'] }}: KES {{ number_format($point['value'], 0) }}">
                        <div class="w-full rounded-t bg-teal-500"
                            style="height: {{ max(2, ($point['value'] / $maxDaily) * 160) }}px"></div>
                        @if ($chart->count() <= 31)
                            <span class="text-[9px] whitespace-nowrap text-zinc-400">{{ $point['label'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="py-10 text-center text-sm text-zinc-400">No paid orders in this date range.</p>
        @endif
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Top Selling Products</h2>

            @if ($topProducts->isEmpty())
                <p class="py-6 text-center text-sm text-zinc-400">No sales data for this period.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="text-xs tracking-wide text-zinc-500 uppercase">
                        <tr>
                            <th class="py-2">Product</th>
                            <th class="py-2 text-right">Qty Sold</th>
                            <th class="py-2 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach ($topProducts as $product)
                            <tr>
                                <td class="max-w-[220px] truncate py-2 text-zinc-700">{{ $product->product_name }}</td>
                                <td class="py-2 text-right text-zinc-600">{{ $product->qty_sold }}</td>
                                <td class="py-2 text-right font-medium text-zinc-900">KES
                                    {{ number_format((float) $product->revenue, 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Orders by Status</h2>

            @if ($statusBreakdown->isEmpty())
                <p class="py-6 text-center text-sm text-zinc-400">No orders in this period.</p>
            @else
                <div class="space-y-3">
                    @foreach ($statusBreakdown as $statusName => $count)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <x-shop.status-badge :status="$statusName" />
                                <span class="font-medium text-zinc-700">{{ $count }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-zinc-100">
                                <div class="h-2 rounded-full bg-teal-600"
                                    style="width: {{ ($count / max(1, $statusBreakdown->sum())) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
