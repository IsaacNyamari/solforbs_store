<?php

use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Product;

test('sitemap index lists a sitemap per 1000 products', function () {
    $category = Category::factory()->create();
    Product::factory()->for($category)->count(3)->create();

    $response = $this->get(route('sitemap.index'));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $response->assertSee(route('sitemap.products', 1), false);
    $response->assertSee(route('sitemap.categories'), false);
});

test('product sitemap includes active products but not inactive ones', function () {
    $active = Product::factory()->create();
    $inactive = Product::factory()->inactive()->create();

    $response = $this->get(route('sitemap.products', 1));

    $response->assertOk();
    $response->assertSee(route('shop.product', $active->slug), false);
    $response->assertDontSee(route('shop.product', $inactive->slug), false);
});

test('robots.txt points to the sitemap', function () {
    $response = $this->get('/robots.txt');

    $response->assertOk();
    $response->assertSee(route('sitemap.index'));
});

test('category sitemap lists only categories with active products', function () {
    $active = Category::factory()->create();
    $empty = Category::factory()->create();
    Product::factory()->for($active)->create()->categories()->attach($active);
    Product::factory()->for($empty)->inactive()->create()->categories()->attach($empty);

    $this->get(route('sitemap.categories'))
        ->assertOk()
        ->assertSee(route('shop.category', $active->slug), false)
        ->assertDontSee(route('shop.category', $empty->slug), false);
});

test('brand sitemap lists brands with active products', function () {
    $product = Product::factory()->create();
    $inactive = Product::factory()->inactive()->create();

    $this->get(route('sitemap.index'))->assertSee(route('sitemap.brands'), false);
    $this->get(route('sitemap.brands'))
        ->assertOk()
        ->assertSee(route('shop.brand', $product->brand->slug), false)
        ->assertDontSee(route('shop.brand', $inactive->brand->slug), false);
});

test('product sitemap uses the local image once it has been downloaded', function () {
    $asset = MediaAsset::factory()->completed()->create();
    Product::factory()->create(['image_url' => $asset->source_url, 'image_asset_id' => $asset->id]);
    Product::factory()->create(['image_url' => 'https://cdn.example.com/pending.png']);

    $this->get(route('sitemap.products', 1))
        ->assertSee('/storage/'.$asset->directory().'/w640.webp', false)
        ->assertDontSee('<image:loc>'.$asset->source_url, false)
        ->assertSee('https://cdn.example.com/pending.png', false);
});

test('static sitemap includes indexable informational pages but not account pages', function () {
    $this->get(route('sitemap.static'))
        ->assertSee(route('delivery'), false)
        ->assertSee(route('contact'), false)
        ->assertDontSee(route('cart'), false);
});

test('generated sitemaps are served until the next regeneration', function () {
    $first = Product::factory()->create();

    $this->artisan('sitemap:generate')->assertSuccessful();

    $later = Product::factory()->create();

    $this->get(route('sitemap.products', 1))
        ->assertSee(route('shop.product', $first->slug), false)
        ->assertDontSee(route('shop.product', $later->slug), false);

    $this->artisan('sitemap:generate')->assertSuccessful();

    $this->get(route('sitemap.products', 1))->assertSee(route('shop.product', $later->slug), false);
});

test('product sitemap chunks beyond the catalogue return 404', function () {
    Product::factory()->create();

    $this->get(route('sitemap.products', 2))->assertNotFound();
});
