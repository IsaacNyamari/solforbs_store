<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Livewire;

test('descendantAndSelfIds includes children and grandchildren', function () {
    $parent = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $parent->id]);
    $grandchild = Category::factory()->create(['parent_id' => $child->id]);
    $unrelated = Category::factory()->create();

    $ids = $parent->descendantAndSelfIds();

    expect($ids)->toContain($parent->id, $child->id, $grandchild->id);
    expect($ids)->not->toContain($unrelated->id);
});

test('browsing a parent category shows products tagged only on its subcategories', function () {
    $parent = Category::factory()->create(['name' => 'Computing']);
    $child = Category::factory()->create(['parent_id' => $parent->id, 'name' => 'Laptops']);

    $product = Product::factory()->create(['name' => 'Gaming Laptop']);
    $product->categories()->attach($child);

    $outside = Product::factory()->create(['name' => 'Unrelated Widget']);
    $outsideCategory = Category::factory()->create();
    $outside->categories()->attach($outsideCategory);

    Livewire::test('pages::shop.products', ['category' => $parent])
        ->assertSee('Gaming Laptop')
        ->assertDontSee('Unrelated Widget');
});

test('scopeTopLevel only returns categories without a parent', function () {
    $top = Category::factory()->create();
    Category::factory()->create(['parent_id' => $top->id]);

    $results = Category::topLevel()->get();

    expect($results->pluck('id'))->toContain($top->id);
    expect($results)->toHaveCount(1);
});
