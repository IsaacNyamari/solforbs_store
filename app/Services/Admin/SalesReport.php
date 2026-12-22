<?php

namespace App\Services\Admin;

use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Figures for the admin Sales Reports page, for any date range. Only orders
 * paid through checkout count as sales.
 */
class SalesReport
{
    /** Longer ranges are charted by month instead of by day. */
    private const DAILY_LIMIT = 92;

    /** Times of day are read in the store's local time. */
    private const LOCAL_TIMEZONE = 'Africa/Nairobi';

    /**
     * @return array<string, mixed>
     */
    public function build(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $days = (int) $from->startOfDay()->diffInDays($to->startOfDay()) + 1;
        $previousFrom = $from->subDays($days);
        $previousTo = $to->subDays($days);

        $orders = $this->paidOrders($from, $to);
        $current = $this->totals($from, $to, $orders);
        $previous = $this->totals($previousFrom, $previousTo, $this->paidOrders($previousFrom, $previousTo));

        $kpis = [];

        foreach ($current as $key => $value) {
            $kpis[$key] = [
                'value' => $value,
                'change' => $previous[$key] != 0 ? round(($value - $previous[$key]) / abs($previous[$key]) * 100, 1) : null,
            ];
        }

        $monthly = $days > self::DAILY_LIMIT;

        return [
            'days' => $days,
            'kpis' => $kpis,
            'monthly' => $monthly,
            'series' => $this->series($from, $to, $orders, $monthly),
            'products' => $this->products($from, $to),
            'categories' => $this->grouped($from, $to, 'categories', 'Uncategorised'),
            'brands' => $this->grouped($from, $to, 'brands', 'No brand'),
            'customers' => $this->customers($from, $orders),
            'statuses' => $orders->countBy('status')->sortDesc(),
            'channels' => $this->channels($orders),
            'checkouts' => Order::query()
                ->whereBetween('created_at', [$from, $to])
                ->selectRaw('payment_status, COUNT(*) as checkouts')
                ->groupBy('payment_status')
                ->orderByDesc('checkouts')
                ->pluck('checkouts', 'payment_status'),
            'weekdays' => $this->byLocalTime($orders, 'D', ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']),
            'hours' => $this->byLocalTime($orders, 'H', array_map(fn (int $hour) => sprintf('%02d', $hour), range(0, 23))),
            'refunds' => Refund::query()->with('order')->whereBetween('created_at', [$from, $to])->latest()->limit(10)->get(),
            'openRefunds' => (float) Refund::query()
                ->whereNotIn('status', [Refund::STATUS_PROCESSED, Refund::STATUS_FAILED])
                ->sum('amount'),
        ];
    }

    /**
     * @return Collection<int, Order>
     */
    private function paidOrders(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return Order::query()->paid()->with('payment')->whereBetween('paid_at', [$from, $to])->get();
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return array<string, float|int>
     */
    private function totals(CarbonImmutable $from, CarbonImmutable $to, Collection $orders): array
    {
        $gross = (float) $orders->sum('total');
        $fees = (float) $orders->sum(fn (Order $order) => (float) $order->payment?->getAttribute('fees'));
        $refunded = (float) Refund::query()
            ->where('status', Refund::STATUS_PROCESSED)
            ->whereBetween('processed_at', [$from, $to])
            ->sum('amount');

        return [
            'gross' => $gross,
            'refunded' => $refunded,
            'fees' => $fees,
            'net' => $gross - $refunded - $fees,
            'orders' => $orders->count(),
            'average' => $orders->isEmpty() ? 0.0 : $gross / $orders->count(),
            'items' => (int) $this->soldItems($from, $to)->sum('order_items.quantity'),
            'delivery_fees' => (float) $orders->sum('shipping_fee'),
            'new_customers' => User::query()->where('role', 'customer')->whereBetween('created_at', [$from, $to])->count(),
        ];
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return array<int, array{label: string, orders: int, gross: float, refunded: float}>
     */
    private function series(CarbonImmutable $from, CarbonImmutable $to, Collection $orders, bool $monthly): array
    {
        $key = $monthly ? 'Y-m' : 'Y-m-d';
        $sales = $orders->groupBy(fn (Order $order) => CarbonImmutable::parse($order->getAttribute('paid_at'))->format($key));
        $refunds = Refund::query()
            ->where('status', Refund::STATUS_PROCESSED)
            ->whereBetween('processed_at', [$from, $to])
            ->get()
            ->groupBy(fn (Refund $refund) => CarbonImmutable::parse($refund->getAttribute('processed_at'))->format($key));

        $series = [];
        $cursor = $monthly ? $from->startOfMonth() : $from->startOfDay();

        while ($cursor <= $to) {
            $bucket = $cursor->format($key);
            $series[] = [
                'label' => $cursor->format($monthly ? 'M Y' : 'd M'),
                'orders' => $sales->get($bucket)?->count() ?? 0,
                'gross' => (float) ($sales->get($bucket)?->sum('total') ?? 0),
                'refunded' => (float) ($refunds->get($bucket)?->sum('amount') ?? 0),
            ];
            $cursor = $monthly ? $cursor->addMonth() : $cursor->addDay();
        }

        return $series;
    }

    private function soldItems(CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.paid_at', [$from, $to]);
    }

    /**
     * @return Collection<int, stdClass>
     */
    private function products(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return $this->soldItems($from, $to)
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->selectRaw('order_items.product_id, order_items.product_name as name, SUM(order_items.quantity) as quantity, SUM(order_items.subtotal) as revenue, MAX(products.stock_quantity) as stock')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderByDesc('revenue')
            ->limit(15)
            ->get();
    }

    /**
     * Item sales per category or brand.
     *
     * @param  'categories'|'brands'  $table
     * @return array<int, array{label: string, value: float, quantity: int}>
     */
    private function grouped(CarbonImmutable $from, CarbonImmutable $to, string $table, string $fallback): array
    {
        $foreignKey = $table === 'brands' ? 'products.brand_id' : 'products.category_id';

        return $this->soldItems($from, $to)
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin($table, "{$table}.id", '=', $foreignKey)
            ->select("{$table}.name")
            ->selectRaw('SUM(order_items.subtotal) as revenue, SUM(order_items.quantity) as quantity')
            ->groupBy("{$table}.name")
            ->orderByDesc('revenue')
            ->limit(8)
            ->get()
            ->map(fn (stdClass $row) => ['label' => $row->name ?? $fallback, 'value' => (float) $row->revenue, 'quantity' => (int) $row->quantity])
            ->all();
    }

    /**
     * Buyers are told apart by email, so guests count too. A returning buyer
     * had paid before the range or paid more than once within it.
     *
     * @param  Collection<int, Order>  $orders
     * @return array{total: int, returning: int, top: array<int, array{name: string, email: string, orders: int, spent: float}>}
     */
    private function customers(CarbonImmutable $from, Collection $orders): array
    {
        $buyers = $orders->groupBy(fn (Order $order) => strtolower((string) $order->customer_email));
        $earlier = Order::query()
            ->paid()
            ->where('paid_at', '<', $from)
            ->whereIn(DB::raw('LOWER(customer_email)'), $buyers->keys()->all())
            ->pluck('customer_email')
            ->map(fn (string $email) => strtolower($email))
            ->flip();

        return [
            'total' => $buyers->count(),
            'returning' => $buyers->filter(fn (Collection $own, string $email) => $own->count() > 1 || $earlier->has(strtolower($email)))->count(),
            'top' => $buyers
                ->map(fn (Collection $own, string $email) => [
                    'name' => (string) $own->last()?->customer_name,
                    'email' => $email,
                    'orders' => $own->count(),
                    'spent' => (float) $own->sum('total'),
                ])
                ->sortByDesc('spent')
                ->take(8)
                ->values()
                ->all(),
        ];
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return array<int, array{label: string, value: float, quantity: int}>
     */
    private function channels(Collection $orders): array
    {
        return $orders
            ->groupBy(fn (Order $order) => ucfirst(str_replace('_', ' ', (string) ($order->payment?->getAttribute('channel') ?: 'not recorded'))))
            ->map(fn (Collection $own, string $channel) => ['label' => $channel, 'value' => (float) $own->sum('total'), 'quantity' => $own->count()])
            ->sortByDesc('value')
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @param  array<int, string>  $buckets
     * @return array<int, array{label: string, value: int}>
     */
    private function byLocalTime(Collection $orders, string $format, array $buckets): array
    {
        $counts = $orders->countBy(fn (Order $order) => CarbonImmutable::parse($order->getAttribute('paid_at'))->setTimezone(self::LOCAL_TIMEZONE)->format($format));

        return array_map(fn (string $bucket) => ['label' => $bucket, 'value' => (int) $counts->get($bucket, 0)], $buckets);
    }
}
