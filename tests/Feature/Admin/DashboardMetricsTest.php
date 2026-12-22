<?php

use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Admin\DashboardMetrics;
use App\Services\PaystackService;
use App\Services\SitemapGenerator;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo(now()->setTime(12, 0));
    $this->metrics = fn () => app(DashboardMetrics::class);
});

function paidOrder(float $total, string $paidAt): Order
{
    return Order::factory()->paid()->create(['total' => $total, 'paid_at' => $paidAt, 'created_at' => $paidAt]);
}

test('kpis count only paid orders in the period and compare with the previous period', function () {
    paidOrder(3000, now()->subDays(2));
    paidOrder(1000, now()->subDays(3));
    paidOrder(2000, now()->subDays(10));
    Order::factory()->create(['total' => 99999, 'created_at' => now()->subDay()]);

    $kpis = ($this->metrics)()->kpis('7d');

    expect($kpis['revenue'])->toBe(['value' => 4000.0, 'previous' => 2000.0, 'change' => 100.0])
        ->and($kpis['orders'])->toBe(['value' => 2, 'previous' => 1, 'change' => 100.0])
        ->and($kpis['average_order']['value'])->toBe(2000.0);
});

test('payment success ignores checkouts still waiting for the m-pesa pin', function () {
    paidOrder(1000, now()->subHour());
    Order::factory()->create(['payment_status' => 'failed', 'created_at' => now()->subHours(2)]);
    Order::factory()->create(['payment_status' => 'pending', 'created_at' => now()->subMinutes(5)]);

    expect(($this->metrics)()->kpis('today')['payment_success'])->toBe(['paid' => 1, 'settled' => 2, 'rate' => 50.0]);
});

test('the revenue series has one bucket per day or per hour today', function () {
    paidOrder(2500, now()->subDay()->setTime(9, 0));

    $week = ($this->metrics)()->revenueSeries('7d');
    $today = ($this->metrics)()->revenueSeries('today');

    expect($week)->toHaveCount(7)
        ->and($week[5]['value'])->toBe(2500.0)
        ->and($today)->toHaveCount(13)
        ->and($today[0]['label'])->toBe('00:00');
});

test('best sellers are ranked by revenue from paid orders', function () {
    $router = Product::factory()->create(['name' => 'Router']);
    $cable = Product::factory()->create(['name' => 'Cable']);
    $order = paidOrder(10000, now()->subDay());
    $order->items()->create(['product_id' => $router->id, 'product_name' => 'Router', 'unit_price' => 4000, 'quantity' => 2, 'subtotal' => 8000]);
    $order->items()->create(['product_id' => $cable->id, 'product_name' => 'Cable', 'unit_price' => 500, 'quantity' => 4, 'subtotal' => 2000]);
    Order::factory()->create()->items()->create(['product_id' => $cable->id, 'product_name' => 'Cable', 'unit_price' => 500, 'quantity' => 100, 'subtotal' => 50000]);

    expect(($this->metrics)()->topProducts('30d'))->toBe([
        ['product_id' => $router->id, 'name' => 'Router', 'quantity' => 2, 'revenue' => 8000.0],
        ['product_id' => $cable->id, 'name' => 'Cable', 'quantity' => 4, 'revenue' => 2000.0],
    ]);
});

test('needs attention lists only items with something to do, linking to filtered lists', function () {
    Order::factory()->paid()->create();
    Product::factory()->outOfStock()->create();
    Product::factory()->create(['stock_quantity' => 3]);
    Message::factory()->create(['is_read' => false]);

    $items = collect(($this->metrics)()->attention())->keyBy('label');

    expect($items['Paid orders to fulfil']['count'])->toBe(1)
        ->and($items['Paid orders to fulfil']['url'])->toBe(route('admin.orders.index', ['status' => 'processing']))
        ->and($items['Active products out of stock']['url'])->toBe(route('admin.products.index', ['status' => 'out_of_stock']))
        ->and($items['Products low on stock (1-5 left)']['count'])->toBe(1)
        ->and($items['Unread customer messages']['count'])->toBe(1)
        ->and($items->has('Product images that failed to download'))->toBeFalse();
});

test('store health flags payment keys, a stuck queue and a stale sitemap', function () {
    config(['services.paystack.secret_key' => 'sk_test_123', 'services.paystack.public_key' => 'pk_test_123']);
    DB::table('jobs')->insert(['queue' => 'default', 'payload' => '{}', 'attempts' => 0, 'available_at' => now()->subHour()->getTimestamp(), 'created_at' => now()->subHour()->getTimestamp()]);
    Setting::set(SitemapGenerator::LAST_GENERATED_SETTING, now()->subHours(5)->toIso8601String());

    $health = collect(($this->metrics)()->health())->keyBy('label');

    expect($health['Payments']['status'])->toBe('warn')
        ->and($health['Background jobs']['status'])->toBe('fail')
        ->and($health['Background jobs']['detail'])->toContain('queue worker may be stopped')
        ->and($health['Scheduler & sitemap']['status'])->toBe('warn');
});

test('a health check that throws is reported without breaking the dashboard', function () {
    $this->mock(PaystackService::class)->shouldReceive('isConfigured')->andThrow(new RuntimeException('boom'));

    $payments = collect(app(DashboardMetrics::class)->health())->firstWhere('label', 'Payments');
    expect($payments['status'])->toBe('fail');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('This check could not run');
});

test('the dashboard renders every section and switches periods', function () {
    paidOrder(4200, now()->subDay());

    Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.dashboard')
        ->assertSee('KES 4,200')
        ->assertSee('Needs attention')
        ->assertSee('Store health')
        ->assertSee('Best sellers')
        ->set('period', 'today')
        ->assertSee('No paid orders in this period yet.')
        ->set('period', 'not-a-period')
        ->assertSet('period', '30d');
});

test('the dashboard handles a brand new store with no data', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard', ['period' => '90d']))
        ->assertOk()
        ->assertSee('No earlier data to compare')
        ->assertSee('No sales in this period yet.')
        ->assertSee('No paid orders yet.');
});

test('the products list can be filtered to out-of-stock items', function () {
    $out = Product::factory()->outOfStock()->create(['name' => 'Sold Out Router']);
    $in = Product::factory()->create(['name' => 'Plenty Cable']);

    Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.products')
        ->set('status', 'out_of_stock')
        ->assertSee($out->name)
        ->assertDontSee($in->name);
});

test('the email check warns about log mail and placeholder smtp servers', function (array $mail, string $status) {
    config($mail);

    expect(collect(app(DashboardMetrics::class)->health())->firstWhere('label', 'Email')['status'])->toBe($status);
})->with([
    'log mailer' => [['mail.default' => 'log'], 'warn'],
    'placeholder smtp' => [['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 2525], 'warn'],
    'real smtp' => [['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'mail.example.com', 'mail.mailers.smtp.port' => 587], 'ok'],
]);
