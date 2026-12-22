<?php

namespace App\Services\Admin;

use App\Models\MediaAsset;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Assistant\GeminiClient;
use App\Services\Assistant\ShoppingAssistant;
use App\Services\Media\MediaMigration;
use App\Services\PaystackService;
use App\Services\SitemapGenerator;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Figures for the admin dashboard. Every number comes from real store data;
 * only orders paid through checkout count as sales. Each store-health check
 * is isolated so a failing check is reported instead of breaking the page.
 */
class DashboardMetrics
{
    public const PERIODS = ['today' => 'Today', '7d' => '7 days', '30d' => '30 days', '90d' => '90 days'];

    public function __construct(
        protected PaystackService $paystack,
        protected GeminiClient $gemini,
        protected MediaMigration $media,
    ) {}

    /**
     * @return array{start: CarbonImmutable, end: CarbonImmutable, previous_start: CarbonImmutable, previous_end: CarbonImmutable, days: int}
     */
    public function range(string $period): array
    {
        $now = CarbonImmutable::now();

        if ($period === 'today') {
            $start = $now->startOfDay();

            return ['start' => $start, 'end' => $now, 'previous_start' => $start->subDay(), 'previous_end' => $now->subDay(), 'days' => 1];
        }

        $days = (int) rtrim(array_key_exists($period, self::PERIODS) ? $period : '30d', 'd');
        $start = $now->subDays($days - 1)->startOfDay();

        return ['start' => $start, 'end' => $now, 'previous_start' => $start->subDays($days), 'previous_end' => $start, 'days' => $days];
    }

    /**
     * @return array<string, array{value: float|int, previous: float|int|null, change: float|null}|array{paid: int, settled: int, rate: float|null}>
     */
    public function kpis(string $period): array
    {
        $range = $this->range($period);
        $current = $this->sales($range['start'], $range['end']);
        $previous = $this->sales($range['previous_start'], $range['previous_end']);

        $customers = fn (CarbonImmutable $from, CarbonImmutable $to) => User::query()->where('role', 'customer')->whereBetween('created_at', [$from, $to])->count();
        $newCustomers = $customers($range['start'], $range['end']);
        $previousCustomers = $customers($range['previous_start'], $range['previous_end']);

        return [
            'revenue' => $this->compare($current['revenue'], $previous['revenue']),
            'orders' => $this->compare($current['orders'], $previous['orders']),
            'average_order' => $this->compare($current['average'], $previous['average']),
            'new_customers' => $this->compare($newCustomers, $previousCustomers),
            'payment_success' => $this->paymentSuccess($range['start'], $range['end']),
        ];
    }

    /**
     * Paid revenue per hour (today) or per day.
     *
     * @return array<int, array{label: string, value: float}>
     */
    public function revenueSeries(string $period): array
    {
        $range = $this->range($period);
        $hourly = $period === 'today';

        $totals = [];

        foreach (Order::query()->paid()->whereBetween('paid_at', [$range['start'], $range['end']])->get(['paid_at', 'total']) as $order) {
            $key = CarbonImmutable::parse($order->getAttribute('paid_at'))->format($hourly ? 'H' : 'Y-m-d');
            $totals[$key] = ($totals[$key] ?? 0.0) + (float) $order->total;
        }

        $series = [];
        $cursor = $range['start'];

        while ($cursor <= $range['end']) {
            $key = $cursor->format($hourly ? 'H' : 'Y-m-d');
            $series[] = ['label' => $hourly ? $cursor->format('H:00') : $cursor->format('d M'), 'value' => $totals[$key] ?? 0.0];
            $cursor = $hourly ? $cursor->addHour() : $cursor->addDay();
        }

        return $series;
    }

    /**
     * Best sellers by revenue among paid orders in the period.
     *
     * @return array<int, array{product_id: int|null, name: string, quantity: int, revenue: float}>
     */
    public function topProducts(string $period, int $limit = 5): array
    {
        $range = $this->range($period);

        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.paid_at', [$range['start'], $range['end']])
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->selectRaw('order_items.product_id, order_items.product_name, SUM(order_items.quantity) as quantity, SUM(order_items.subtotal) as revenue')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get()
            ->map(fn (object $row) => [
                'product_id' => $row->product_id !== null ? (int) $row->product_id : null,
                'name' => (string) $row->product_name,
                'quantity' => (int) $row->quantity,
                'revenue' => (float) $row->revenue,
            ])
            ->all();
    }

    /**
     * Things the admin should act on, only those with something to do.
     *
     * @return array<int, array{label: string, count: int, tone: string, url: string|null}>
     */
    public function attention(): array
    {
        $items = [
            ['label' => 'Paid orders to fulfil', 'count' => Order::query()->paid()->where('status', 'processing')->count(), 'tone' => 'amber', 'url' => route('admin.orders.index', ['status' => 'processing'])],
            ['label' => 'Active products out of stock', 'count' => Product::query()->active()->where('stock_quantity', 0)->count(), 'tone' => 'red', 'url' => route('admin.products.index', ['status' => 'out_of_stock'])],
            ['label' => 'Products low on stock (1-5 left)', 'count' => Product::query()->active()->whereBetween('stock_quantity', [1, 5])->count(), 'tone' => 'amber', 'url' => route('admin.products.index', ['status' => 'low_stock'])],
            ['label' => 'Unread customer messages', 'count' => Message::query()->unread()->count(), 'tone' => 'blue', 'url' => route('admin.messages.index', ['filter' => 'unread'])],
            ['label' => 'M-Pesa payments failed or cancelled (24 h)', 'count' => Order::query()->where('payment_status', 'failed')->where('created_at', '>=', now()->subDay())->count(), 'tone' => 'zinc', 'url' => null],
            ['label' => 'Product images that failed to download', 'count' => MediaAsset::query()->where('status', MediaAsset::STATUS_FAILED)->count(), 'tone' => 'zinc', 'url' => route('admin.images')],
        ];

        return array_values(array_filter($items, fn (array $item) => $item['count'] > 0));
    }

    /**
     * @return array<int, array{label: string, status: 'ok'|'warn'|'fail', detail: string, url: string|null}>
     */
    public function health(): array
    {
        return [
            $this->check('Payments', fn () => $this->paymentsCheck(), route('admin.settings', ['tab' => 'paystack'])),
            $this->check('Background jobs', fn () => $this->queueCheck(), null),
            $this->check('Scheduler & sitemap', fn () => $this->sitemapCheck(), route('admin.settings', ['tab' => 'seo'])),
            $this->check('Search engines', fn () => config('seo.indexable')
                ? ['ok', 'The store can be indexed by Google and Bing.']
                : ['warn', 'Indexing is off: the store is hidden from search engines.'], route('admin.settings', ['tab' => 'seo'])),
            $this->check('Product images', fn () => $this->imagesCheck(), route('admin.images')),
            $this->check('Shopping assistant', fn () => match (true) {
                ! ShoppingAssistant::isEnabled() => ['warn', 'Turned off: hidden from shoppers. Use the switch above to turn it on.'],
                $this->gemini->isConfigured() => ['ok', 'On, powered by Gemini.'],
                default => ['warn', 'On, but there is no Gemini key, so it uses keyword search only.'],
            }, null),
            $this->check('Email', fn () => $this->mailCheck(), route('admin.settings', ['tab' => 'mail'])),
        ];
    }

    /**
     * @return array{revenue: float, orders: int, average: float}
     */
    protected function sales(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $row = Order::query()->paid()->whereBetween('paid_at', [$from, $to])->selectRaw('COUNT(*) as orders, COALESCE(SUM(total), 0) as revenue')->toBase()->first();
        $orders = (int) ($row->orders ?? 0);
        $revenue = (float) ($row->revenue ?? 0);

        return ['revenue' => $revenue, 'orders' => $orders, 'average' => $orders > 0 ? round($revenue / $orders, 2) : 0.0];
    }

    /**
     * Share of finished checkout attempts that were paid. Attempts still
     * awaiting the customer's M-Pesa PIN (under 30 minutes old) are left out.
     *
     * @return array{paid: int, settled: int, rate: float|null}
     */
    protected function paymentSuccess(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $attempts = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->where(fn ($query) => $query->where('payment_status', '!=', 'pending')->orWhere('created_at', '<', now()->subMinutes(30)));

        $settled = (clone $attempts)->count();
        $paid = (clone $attempts)->where('payment_status', 'paid')->count();

        return ['paid' => $paid, 'settled' => $settled, 'rate' => $settled > 0 ? round($paid / $settled * 100, 1) : null];
    }

    /**
     * @return array{value: float|int, previous: float|int, change: float|null}
     */
    protected function compare(float|int $current, float|int $previous): array
    {
        return [
            'value' => $current,
            'previous' => $previous,
            'change' => $previous > 0 ? round(($current - $previous) / $previous * 100, 1) : null,
        ];
    }

    /**
     * @param  callable(): array{0: 'ok'|'warn'|'fail', 1: string}  $check
     * @return array{label: string, status: 'ok'|'warn'|'fail', detail: string, url: string|null}
     */
    protected function check(string $label, callable $check, ?string $url): array
    {
        try {
            [$status, $detail] = $check();
        } catch (Throwable $exception) {
            report($exception);
            [$status, $detail] = ['fail', 'This check could not run: '.class_basename($exception).'.'];
        }

        return ['label' => $label, 'status' => $status, 'detail' => $detail, 'url' => $url];
    }

    /**
     * @return array{0: 'ok'|'warn'|'fail', 1: string}
     */
    protected function paymentsCheck(): array
    {
        if (! $this->paystack->isConfigured()) {
            return ['fail', 'Paystack keys are missing: customers cannot pay.'];
        }

        return str_starts_with((string) config('services.paystack.secret_key'), 'sk_live_')
            ? ['ok', 'Paystack live keys are set; M-Pesa payments are real.']
            : ['warn', 'Paystack test keys are set: payments are not real.'];
    }

    /**
     * @return array{0: 'ok'|'warn'|'fail', 1: string}
     */
    protected function queueCheck(): array
    {
        $waiting = DB::table('jobs')->count();
        $oldest = $waiting > 0 ? DB::table('jobs')->min('available_at') : null;
        $failed = DB::table('failed_jobs')->where('failed_at', '>=', now()->subWeek())->count();

        if ($oldest !== null && (int) $oldest < now()->subMinutes(10)->getTimestamp()) {
            return ['fail', "{$waiting} jobs are waiting, the oldest for over 10 minutes. The queue worker may be stopped."];
        }

        if ($failed > 0) {
            return ['warn', "{$failed} background ".($failed === 1 ? 'job' : 'jobs').' failed in the last 7 days.'];
        }

        return ['ok', $waiting > 0 ? "{$waiting} jobs being processed." : 'Queue is idle with no recent failures.'];
    }

    /**
     * The sitemap is rebuilt hourly by the scheduler, so its age shows whether the scheduler runs.
     *
     * @return array{0: 'ok'|'warn'|'fail', 1: string}
     */
    protected function sitemapCheck(): array
    {
        $generated = Setting::get(SitemapGenerator::LAST_GENERATED_SETTING);

        if ($generated === null) {
            return ['warn', 'Sitemaps have never been generated. Check the scheduler cron job.'];
        }

        $at = CarbonImmutable::parse($generated);

        return $at->lt(now()->subHours(2))
            ? ['warn', 'Sitemaps were last generated '.$at->diffForHumans().'. The scheduler may not be running.']
            : ['ok', 'Sitemaps were generated '.$at->diffForHumans().'.'];
    }

    /**
     * @return array{0: 'ok'|'warn'|'fail', 1: string}
     */
    protected function mailCheck(): array
    {
        $mailer = (string) config('mail.default');

        if (in_array($mailer, ['log', 'array'], true)) {
            return ['warn', 'Emails are only written to the log, not sent. Set up mail to email customers.'];
        }

        if ($mailer === 'smtp') {
            $host = (string) config('mail.mailers.smtp.host');
            $port = (int) config('mail.mailers.smtp.port');

            if ($host === '' || ($port === 2525 && in_array($host, ['127.0.0.1', 'localhost'], true))) {
                return ['warn', 'SMTP still points to a placeholder server, so emails will not be delivered.'];
            }

            return ['ok', "Mail is sent through {$host}:{$port}."];
        }

        return ['ok', "Mail is sent with \"{$mailer}\"."];
    }

    /**
     * @return array{0: 'ok'|'warn'|'fail', 1: string}
     */
    protected function imagesCheck(): array
    {
        $stats = $this->media->stats();

        if ($this->media->isPaused()) {
            return ['warn', 'Image downloads are paused.'];
        }

        if ($stats['failed'] > 0 || $stats['missing'] > 0) {
            return ['warn', "{$stats['failed']} failed and {$stats['missing']} missing images out of ".number_format($stats['total']).'.'];
        }

        return ['ok', number_format($stats['completed']).' of '.number_format($stats['total']).' images are stored on this server.'];
    }
}
