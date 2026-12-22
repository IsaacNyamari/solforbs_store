<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

test('admin can create a category', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.category-form')
        ->set('name', 'Home Appliances')
        ->call('save');

    $this->assertDatabaseHas('categories', [
        'name' => 'Home Appliances',
        'slug' => 'home-appliances',
    ]);
});

test('admin can edit an existing category', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Old Name']);

    Livewire::actingAs($admin)
        ->test('pages::admin.category-form', ['category' => $category])
        ->set('name', 'New Name')
        ->call('save');

    expect($category->fresh()->name)->toBe('New Name');
});

test('admin cannot delete a category that still has products', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    Product::factory()->for($category)->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.categories')
        ->call('delete', $category->id);

    $this->assertDatabaseHas('categories', ['id' => $category->id]);
});

test('admin can delete an empty category', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.categories')
        ->call('delete', $category->id);

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('non admins cannot access category management', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.categories.index'));

    $response->assertForbidden();
});
