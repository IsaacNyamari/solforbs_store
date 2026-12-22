<?php

use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('checkout fails gracefully when paystack is not configured', function () {
    config(['services.paystack.secret_key' => null]);

    $product = Product::factory()->create(['price' => 1000]);
    app(Cart::class)->add($product, 1);

    Livewire::test('pages::shop.checkout')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Nairobi')
        ->set('deliveryZone', 'nairobi')
        ->set('address', '123 Test Street')
        ->call('placeOrder')
        ->assertHasErrors('cart');

    expect(Order::count())->toBe(0);
});

test('checkout creates an order and sends an M-Pesa payment prompt', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);

    Http::fake([
        'api.paystack.co/charge' => Http::response([
            'status' => true,
            'message' => 'Charge attempted',
            'data' => [
                'reference' => 'fake-reference',
                'status' => 'pay_offline',
                'display_text' => 'Enter your M-Pesa PIN to complete this transaction.',
            ],
        ]),
    ]);

    $product = Product::factory()->create(['price' => 6000]);
    app(Cart::class)->add($product, 1);

    Livewire::test('pages::shop.checkout')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Nairobi')
        ->set('deliveryZone', 'nairobi')
        ->set('address', '123 Test Street')
        ->call('placeOrder')
        ->assertSet('processing', true)
        ->assertSet('statusMessage', 'Enter your M-Pesa PIN to complete this transaction.')
        ->assertNoRedirect();

    expect(Order::count())->toBe(1);

    $order = Order::first();
    expect($order->customer_email)->toBe('jane@example.com');
    expect($order->payment_status)->toBe('pending');
    expect((float) $order->subtotal)->toBe(6000.0);
    expect($order->items)->toHaveCount(1);

    Http::assertSent(fn ($request) => $request->url() === 'https://api.paystack.co/charge'
        && $request['mobile_money']['phone'] === '+254712345678');
});

test('polling confirms payment and completes the order', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);

    Http::fake([
        'api.paystack.co/charge' => Http::response([
            'status' => true,
            'data' => ['reference' => 'fake-reference', 'status' => 'pay_offline'],
        ]),
    ]);

    $product = Product::factory()->create(['price' => 1000, 'stock_quantity' => 10]);
    app(Cart::class)->add($product, 2);

    $component = Livewire::test('pages::shop.checkout')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Nairobi')
        ->set('deliveryZone', 'nairobi')
        ->set('address', '123 Test Street')
        ->call('placeOrder');

    $order = Order::first();

    Http::fake([
        'api.paystack.co/*' => Http::response([
            'status' => true,
            'data' => ['status' => 'success', 'amount' => $order->total * 100, 'currency' => 'KES'],
        ]),
    ]);

    $component->call('checkPaymentStatus')
        ->assertRedirect(route('order.success', $order->order_number));

    $order->refresh();
    $product->refresh();

    expect($order->payment_status)->toBe('paid');
    expect($order->status)->toBe('processing');
    expect($product->stock_quantity)->toBe(8);
});

test('polling surfaces the real paystack failure reason as a toast', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);

    Http::fake([
        'api.paystack.co/charge' => Http::response([
            'status' => true,
            'data' => ['reference' => 'fake-reference', 'status' => 'pay_offline'],
        ]),
    ]);

    $product = Product::factory()->create(['price' => 1000]);
    app(Cart::class)->add($product, 1);

    $component = Livewire::test('pages::shop.checkout')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Nairobi')
        ->set('deliveryZone', 'nairobi')
        ->set('address', '123 Test Street')
        ->call('placeOrder');

    $order = Order::first();

    Http::fake([
        'api.paystack.co/*' => Http::response([
            'status' => true,
            'data' => ['status' => 'failed', 'gateway_response' => 'Request Cancelled by user.'],
        ]),
    ]);

    $component->call('checkPaymentStatus')
        ->assertSet('processing', false)
        ->assertDispatched('toast-show');

    expect($order->fresh()->payment_status)->toBe('failed');
});

test('paystack webhook completes the order when the payment succeeds', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);

    $product = Product::factory()->create(['stock_quantity' => 10]);

    $order = Order::factory()->create([
        'payment_reference' => 'PSK-TEST-123',
        'subtotal' => $product->price,
        'total' => $product->price,
    ]);

    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'unit_price' => $product->price,
        'quantity' => 2,
        'subtotal' => $product->price * 2,
    ]);

    $payload = [
        'event' => 'charge.success',
        'data' => [
            'reference' => 'PSK-TEST-123',
            'amount' => $order->total * 100,
            'currency' => 'KES',
        ],
    ];

    // The webhook only names the order: the outcome is read back from Paystack.
    Http::fake(['api.paystack.co/transaction/verify/PSK-TEST-123' => Http::response([
        'status' => true,
        'data' => [...$payload['data'], 'status' => 'success'],
    ])]);

    $body = json_encode($payload);
    $signature = hash_hmac('sha512', $body, 'sk_test_fake');

    $response = $this->call('POST', route('webhooks.paystack'), [], [], [], [
        'HTTP_x-paystack-signature' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], $body);

    $response->assertOk();

    $order->refresh();
    $product->refresh();

    expect($order->payment_status)->toBe('paid');
    expect($product->stock_quantity)->toBe(8);
});

test('paystack webhook rejects an invalid signature', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);

    $response = $this->postJson(route('webhooks.paystack'), [
        'event' => 'charge.success',
        'data' => ['reference' => 'does-not-matter'],
    ], ['x-paystack-signature' => 'invalid']);

    $response->assertStatus(401);
});

test('delivery is free within Nairobi only once the order reaches KES 5,000', function (string $zone, float $price, float $expectedFee) {
    app(Cart::class)->add(Product::factory()->create(['price' => $price]), 1);

    Livewire::test('pages::shop.checkout')
        ->set('deliveryZone', $zone)
        ->assertViewHas('shipping', $expectedFee)
        // The delivery fee is paid on delivery, so it is never charged online.
        ->assertViewHas('total', $price);
})->with([
    'nairobi above threshold' => ['nairobi', 6000, 0.0],
    'nairobi exactly at threshold' => ['nairobi', 5000, 0.0],
    'nairobi below threshold' => ['nairobi', 4999, 300.0],
    'outside nairobi above threshold' => ['outside_nairobi', 6000, 300.0],
    'outside nairobi below threshold' => ['outside_nairobi', 1000, 300.0],
]);

test('checkout requires a delivery area before placing the order', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);
    Http::fake();
    app(Cart::class)->add(Product::factory()->create(['price' => 6000]), 1);

    Livewire::test('pages::shop.checkout')
        ->assertViewHas('shipping', null)
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Mombasa')
        ->set('address', '123 Test Street')
        ->call('placeOrder')
        ->assertHasErrors(['deliveryZone' => 'required']);

    expect(Order::count())->toBe(0);
    Http::assertNothingSent();
});

test('orders outside Nairobi record the delivery fee without charging it online', function () {
    config(['services.paystack.secret_key' => 'sk_test_fake']);
    Http::fake(['api.paystack.co/charge' => Http::response(['status' => true, 'data' => ['reference' => 'ref', 'status' => 'pay_offline']])]);
    app(Cart::class)->add(Product::factory()->create(['price' => 6000]), 1);

    Livewire::test('pages::shop.checkout')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '0712345678')
        ->set('city', 'Mombasa')
        ->set('deliveryZone', 'outside_nairobi')
        ->set('address', '123 Test Street')
        ->call('placeOrder');

    $order = Order::sole();
    expect((float) $order->shipping_fee)->toBe(300.0)
        ->and((float) $order->total)->toBe(6000.0)
        ->and($order->shipping_address)->toBe('123 Test Street, Mombasa (Outside Nairobi)');
});
