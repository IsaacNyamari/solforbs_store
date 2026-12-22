<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Livewire;

test('search filters products by name', function () {
    $match = Product::factory()->create(['name' => 'Wireless Router X1']);
    $other = Product::factory()->create(['name' => 'Bluetooth Speaker']);

    Livewire::test('pages::shop.products')
        ->set('search', 'router')
        ->assertSee($match->name)
        ->assertDontSee($other->name);
});

test('category page only shows products in that category', function () {
    $categoryA = Category::factory()->create();
    $categoryB = Category::factory()->create();

    $inCategory = Product::factory()->create(['name' => 'In Category Product']);
    $inCategory->categories()->attach($categoryA);

    $outsideCategory = Product::factory()->create(['name' => 'Outside Category Product']);
    $outsideCategory->categories()->attach($categoryB);

    Livewire::test('pages::shop.products', ['category' => $categoryA])
        ->assertSee($inCategory->name)
        ->assertDontSee($outsideCategory->name);
});

test('on sale filter only shows discounted products', function () {
    $onSale = Product::factory()->onSale()->create(['name' => 'Discounted Item']);
    $regular = Product::factory()->create(['name' => 'Full Price Item']);

    Livewire::test('pages::shop.products')
        ->set('onSale', true)
        ->assertSee($onSale->name)
        ->assertDontSee($regular->name);
});

test('out of stock products cannot be added to cart', function () {
    $product = Product::factory()->outOfStock()->create();

    Livewire::test('pages::shop.products')->call('addToCart', $product->id);

    expect(session()->get('cart', []))->toBeEmpty();
});

test('loading more reveals additional products beyond the first page', function () {
    Product::factory()->count(30)->sequence(fn ($sequence) => [
        'name' => "Sequenced Product {$sequence->index}",
        'created_at' => now()->subMinutes($sequence->index),
    ])->create();

    $oldestProductName = 'Sequenced Product 29';

    $component = Livewire::test('pages::shop.products', ['category' => null])
        ->set('sort', 'latest')
        ->assertDontSee($oldestProductName);

    $component->call('loadMore')->assertSee($oldestProductName);
});

test('the default recommended order is stable within a session but differs between sessions', function () {
    Product::factory()->count(50)->sequence(fn ($sequence) => [
        'name' => "Seed Product {$sequence->index}",
    ])->create();

    $orderOf = function (string $html): array {
        preg_match_all('/Seed Product \d+/', $html, $matches);

        return $matches[0];
    };

    session(['products_feed_seed' => 111]);
    $firstOrder = $orderOf(Livewire::test('pages::shop.products')->html());
    $firstOrderAgain = $orderOf(Livewire::test('pages::shop.products')->html());

    expect($firstOrderAgain)->toBe($firstOrder);

    session(['products_feed_seed' => 222]);
    $secondOrder = $orderOf(Livewire::test('pages::shop.products')->html());

    expect($secondOrder)->not->toBe($firstOrder);
});
