<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

beforeEach(function () {
    config(['seo.indexable' => true]);
});

function categoryWithProducts(int $count): Category
{
    $category = Category::factory()->create();
    Product::factory()->for($category)->count($count)->create()->each(fn (Product $product) => $product->categories()->attach($category));

    return $category;
}

test('category pages canonicalise sort and filter variants to the plain url', function () {
    $category = categoryWithProducts(2);

    $this->get(route('shop.category', $category->slug).'?sort=price_asc&on_sale=1&utm_source=x')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('shop.category', $category->slug).'" />', false);
});

test('internal search results are noindex', function () {
    categoryWithProducts(2);

    $this->get(route('shop.index', ['q' => 'router']))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, follow" />', false);
});

test('search matches sku and brand names', function () {
    $brand = Brand::factory()->create(['name' => 'Huawei']);
    $byBrand = Product::factory()->for($brand)->create(['name' => 'B535 Router']);
    $bySku = Product::factory()->create(['name' => 'Mystery Widget', 'sku' => 'RT-9999']);
    $other = Product::factory()->create(['name' => 'Unrelated Cable']);

    $this->get(route('shop.index', ['q' => 'huawei']))->assertSee($byBrand->name)->assertDontSee($other->name);
    $this->get(route('shop.index', ['q' => 'RT-9999']))->assertSee($bySku->name)->assertDontSee($other->name);
});

test('listing pages expose crawlable pagination links with stable pages', function () {
    $category = categoryWithProducts(30);
    $url = route('shop.category', $category->slug);

    $this->get($url)->assertOk()->assertSee('href="'.$url.'?page=2"', false);

    $this->get($url.'?page=2')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.$url.'?page=2" />', false)
        ->assertSee('href="'.$url.'"', false);

    $this->get($url.'?page=3')->assertNotFound();
});

test('category pages publish an item list of their products', function () {
    $category = categoryWithProducts(3);

    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $this->get(route('shop.category', $category->slug))->getContent(), $matches);
    $itemList = collect($matches[1])->map(fn ($json) => json_decode($json, true))->firstWhere('@type', 'ItemList');

    expect($itemList['itemListElement'])->toHaveCount(3)
        ->and($itemList['itemListElement'][0]['position'])->toBe(1);
});

test('brand pages list the brand products with a descriptive heading', function () {
    $brand = Brand::factory()->create(['name' => 'TP-Link']);
    $product = Product::factory()->for($brand)->create();
    $other = Product::factory()->create();

    $this->get(route('shop.brand', $brand->slug))
        ->assertOk()
        ->assertSee('TP-Link Products')
        ->assertSee($product->name)
        ->assertDontSee($other->name)
        ->assertSee('<title>Buy TP-Link Online in Kenya - '.config('app.name').'</title>', false);
});
