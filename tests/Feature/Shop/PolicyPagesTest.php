<?php

use App\Models\Product;
use App\Services\Cart;

test('policy pages render with their key sections', function (string $routeName, string $title, string $section) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee($title, false)
        ->assertSee($section, false)
        ->assertSee(route('contact'), false);
})->with([
    'returns' => ['returns', 'Returns &amp; Refunds', 'How to return an item'],
    'terms' => ['terms', 'Terms &amp; Conditions', 'Governing law'],
    'privacy' => ['privacy', 'Privacy Policy', 'Data Protection Act, 2019'],
    'cookies' => ['cookies', 'Cookie Policy', 'Analytics cookies'],
]);

test('the returns policy uses the configured return and refund periods', function () {
    config(['shop.returns.window_days' => 14, 'shop.returns.refund_days' => 5]);

    $this->get(route('returns'))
        ->assertOk()
        ->assertSeeText('within 14 days of delivery')
        ->assertSeeText('within 5 business days');
});

test('the footer links to every policy page', function () {
    $response = $this->get(route('home'))->assertOk();

    foreach (['returns', 'terms', 'privacy', 'cookies'] as $routeName) {
        $response->assertSee(route($routeName), false);
    }
});

test('checkout links to the terms, returns and privacy policies', function () {
    app(Cart::class)->add(Product::factory()->create(['price' => 1000]), 1);

    $this->get(route('checkout'))
        ->assertOk()
        ->assertSee('By placing your order you agree to our')
        ->assertSee(route('terms'), false)
        ->assertSee(route('returns'), false)
        ->assertSee(route('privacy'), false);
});
