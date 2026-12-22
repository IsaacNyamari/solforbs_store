<?php

use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

test('admin can toggle a product active status', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['is_active' => true]);

    Livewire::actingAs($admin)
        ->test('pages::admin.products')
        ->call('toggleActive', $product->id);

    expect($product->fresh()->is_active)->toBeFalse();
});

test('admin can update product price and stock', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['price' => 1000, 'stock_quantity' => 5]);

    Livewire::actingAs($admin)
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('price', 1500)
        ->set('stockQuantity', 20)
        ->call('save');

    $product->refresh();
    expect((float) $product->price)->toBe(1500.0);
    expect($product->stock_quantity)->toBe(20);
});

test('non admins cannot access the product management page', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.products.index'));

    $response->assertForbidden();
});
