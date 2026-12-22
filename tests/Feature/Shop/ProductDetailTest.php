<?php

use App\Models\Product;

test('product detail page shows product information', function () {
    $product = Product::factory()->create([
        'name' => 'Premium Wireless Headphones',
        'price' => 4999,
    ]);

    $response = $this->get(route('shop.product', $product->slug));

    $response->assertOk();
    $response->assertSee($product->name);
    $response->assertSee('4,999');
});

test('inactive products return a 404', function () {
    $product = Product::factory()->inactive()->create();

    $response = $this->get(route('shop.product', $product->slug));

    $response->assertNotFound();
});
