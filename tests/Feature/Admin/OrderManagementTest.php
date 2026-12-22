<?php

use App\Actions\CompletePaidOrder;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('admin can update a paid order status', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->paid()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.order-show', ['order' => $order])
        ->set('status', 'delivered')
        ->call('updateStatus');

    expect($order->fresh()->status)->toBe('delivered');
});

test('admin orders list can be filtered by status', function () {
    $admin = User::factory()->admin()->create();
    $processing = Order::factory()->paid()->create(['order_number' => 'ORD-PROCESSING']);
    $completed = Order::factory()->paid()->create(['status' => 'completed', 'order_number' => 'ORD-COMPLETED']);

    Livewire::actingAs($admin)
        ->test('pages::admin.orders')
        ->set('status', 'completed')
        ->assertSee($completed->order_number)
        ->assertDontSee($processing->order_number);
});

test('unpaid checkout attempts never appear in the admin orders list or dashboard', function () {
    $admin = User::factory()->admin()->create();
    $paid = Order::factory()->paid()->create(['order_number' => 'ORD-PAID']);
    $unpaid = Order::factory()->create(['order_number' => 'ORD-UNPAID']);
    $failed = Order::factory()->create(['order_number' => 'ORD-FAILED', 'payment_status' => 'failed']);

    $this->actingAs($admin)->get(route('admin.orders.index'))
        ->assertOk()
        ->assertSee($paid->order_number)
        ->assertDontSee($unpaid->order_number)
        ->assertDontSee($failed->order_number);

    Livewire::actingAs($admin)
        ->test('pages::admin.dashboard')
        ->assertSee($paid->order_number)
        ->assertDontSee($unpaid->order_number)
        ->assertViewHas('totalOrders', 1);
});

test('unpaid orders cannot be opened or completed by an admin', function () {
    $admin = User::factory()->admin()->create();
    $unpaid = Order::factory()->create();

    $this->actingAs($admin)->get(route('admin.orders.show', $unpaid))->assertNotFound();

    expect(fn () => Livewire::actingAs($admin)
        ->test('pages::admin.orders')
        ->call('updateStatus', $unpaid->id, 'delivered'))
        ->toThrow(ModelNotFoundException::class);

    expect($unpaid->fresh()->status)->toBe('pending');
});

test('only fulfilment statuses can be set on a paid order', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->paid()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.order-show', ['order' => $order])
        ->set('status', 'shipped-to-nowhere')
        ->call('updateStatus')
        ->assertHasErrors('status');

    expect($order->fresh()->status)->toBe('processing');
});

test('an order is only marked paid when the confirmed charge covers the full total', function (array $charge, bool $expectedPaid) {
    $order = Order::factory()->create(['total' => 6300, 'currency' => 'KES', 'payment_reference' => 'PSK-1']);

    $result = app(CompletePaidOrder::class)($order, $charge);

    expect($result)->toBe($expectedPaid)
        ->and($order->fresh()->payment_status)->toBe($expectedPaid ? 'paid' : 'failed');
})->with([
    'exact amount' => [['status' => 'success', 'amount' => 630000, 'currency' => 'KES'], true],
    'underpaid' => [['status' => 'success', 'amount' => 100, 'currency' => 'KES'], false],
    'wrong currency' => [['status' => 'success', 'amount' => 630000, 'currency' => 'USD'], false],
    'not successful' => [['status' => 'pending', 'amount' => 630000, 'currency' => 'KES'], false],
    'missing amount' => [['status' => 'success', 'currency' => 'KES'], false],
]);
