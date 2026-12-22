<?php

use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

test('admin can create a brand', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.brand-form')
        ->set('name', 'Samsung')
        ->call('save');

    $this->assertDatabaseHas('brands', ['name' => 'Samsung', 'slug' => 'samsung']);
});

test('admin cannot delete a brand that still has products', function () {
    $admin = User::factory()->admin()->create();
    $brand = Brand::factory()->create();
    Product::factory()->for($brand)->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.brands')
        ->call('delete', $brand->id);

    $this->assertDatabaseHas('brands', ['id' => $brand->id]);
});

test('non admins cannot access brand management', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.brands.index'));

    $response->assertForbidden();
});
