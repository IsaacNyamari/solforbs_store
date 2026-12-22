<?php

use App\Models\Product;
use App\Services\Cart;
use Livewire\Livewire;

test('a product can be added to the cart', function () {
    $product = Product::factory()->create(['price' => 1000]);

    app(Cart::class)->add($product, 2);

    $items = app(Cart::class)->items();

    expect($items)->toHaveCount(1);
    expect($items->first()['quantity'])->toBe(2);
    expect($items->first()['subtotal'])->toBe(2000.0);
});

test('cart quantity cannot exceed available stock', function () {
    $product = Product::factory()->create(['stock_quantity' => 3]);

    app(Cart::class)->add($product, 10);

    expect(app(Cart::class)->items()->first()['quantity'])->toBe(3);
});

test('cart page allows updating quantity and removing items', function () {
    $product = Product::factory()->create(['price' => 500]);
    app(Cart::class)->add($product, 1);

    Livewire::test('pages::shop.cart')
        ->call('updateQuantity', $product->id, 3)
        ->assertSee('1,500');

    Livewire::test('pages::shop.cart')
        ->call('removeItem', $product->id);

    expect(app(Cart::class)->isEmpty())->toBeTrue();
});
