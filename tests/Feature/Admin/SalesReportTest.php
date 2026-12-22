<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use App\Services\Admin\SalesReport;
use Carbon\CarbonImmutable;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo('2026-06-20 12:00:00');
});

test('net revenue takes processed refunds and paystack fees off gross sales', function () {
    $product = Product::factory()->create(['name' => 'Router', 'stock_quantity' => 3]);
    $order = Order::factory()->paid()->create(['total' => 5000, 'customer_email' => 'Buyer@example.com']);
    $order->items()->create(['product_id' => $product->id, 'product_name' => 'Router', 'unit_price' => 2500, 'quantity' => 2, 'subtotal' => 5000]);
    $order->payment()->create(['reference' => 'PSK-1', 'amount' => 5000, 'fees' => 75, 'status' => 'success', 'channel' => 'mobile_money']);
    Order::factory()->paid()->create(['total' => 2000, 'customer_email' => 'buyer@example.com', 'paid_at' => now()->subDays(40)]);
    Refund::factory()->create(['order_id' => $order->id, 'amount' => 1000, 'status' => Refund::STATUS_PROCESSED, 'processed_at' => now()]);
    Refund::factory()->create(['order_id' => $order->id, 'amount' => 400, 'status' => Refund::STATUS_PENDING]);

    $report = app(SalesReport::class)->build(CarbonImmutable::now()->subDays(29)->startOfDay(), CarbonImmutable::now()->endOfDay());

    expect($report['kpis']['gross']['value'])->toBe(5000.0)
        ->and($report['kpis']['refunded']['value'])->toBe(1000.0)
        ->and($report['kpis']['net']['value'])->toBe(3925.0)
        ->and($report['kpis']['gross']['change'])->toBe(150.0)
        ->and($report['kpis']['items']['value'])->toBe(2)
        ->and((string) $report['checkouts']['paid'])->toBe('2')
        ->and($report['openRefunds'])->toBe(400.0)
        ->and($report['customers'])->toMatchArray(['total' => 1, 'returning' => 1])
        ->and($report['channels'][0]['label'])->toBe('Mobile money')
        ->and($report['categories'][0]['value'])->toBe(5000.0)
        ->and($report['series'])->toHaveCount(30);
});

test('long ranges are charted by month', function () {
    $report = app(SalesReport::class)->build(CarbonImmutable::parse('2026-01-01'), CarbonImmutable::now()->endOfDay());

    expect($report['monthly'])->toBeTrue()
        ->and(array_column($report['series'], 'label'))->toBe(['Jan 2026', 'Feb 2026', 'Mar 2026', 'Apr 2026', 'May 2026', 'Jun 2026']);
});

test('the reports page shows its sections and applies presets', function () {
    $order = Order::factory()->paid()->create(['total' => 4200]);
    $order->items()->create(['product_name' => 'Old Modem', 'unit_price' => 4200, 'quantity' => 1, 'subtotal' => 4200]);

    Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.reports')
        ->assertSee('Net revenue')
        ->assertSee('KES 4,200')
        ->assertSee('Old Modem')
        ->assertSee('Top customers')
        ->call('preset', 'last_month')
        ->assertSet('from', '2026-05-01')
        ->assertSet('to', '2026-05-31')
        ->assertSee('No paid orders in this date range.');
});

test('bad or reversed dates in the address do not break the page', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.reports', ['from' => 'nonsense', 'to' => '']))->assertOk();
    $this->get(route('admin.reports', ['from' => '2026-06-10', 'to' => '2026-06-01']))
        ->assertOk()
        ->assertSee('01 Jun 2026 to 10 Jun 2026');
});
