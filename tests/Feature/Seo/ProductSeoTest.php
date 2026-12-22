<?php

use App\Models\Brand;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    config(['seo.indexable' => true]);
});

/**
 * @return array<int, array<string, mixed>>
 */
function jsonLdBlocks(string $html): array
{
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

    return array_map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);
}

function productSchema(string $html): array
{
    return collect(jsonLdBlocks($html))->firstWhere('@type', 'Product');
}

test('product page renders title, description and canonical in the initial html', function () {
    $product = Product::factory()->create(['name' => 'Archer C6 Router', 'price' => 4999]);

    $response = $this->get(route('shop.product', $product->slug).'?utm_source=newsletter');

    $response->assertOk()
        ->assertSee('<title>'.e($product->seoTitle()).' - '.config('app.name').'</title>', false)
        ->assertSee('<meta name="description" content="Buy Archer C6 Router online in Kenya for KES 4,999.', false)
        ->assertSee('<link rel="canonical" href="'.route('shop.product', $product->slug).'" />', false)
        ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large" />', false);
});

test('product titles are unique and add the brand when the name lacks it', function () {
    $brand = Brand::factory()->create(['name' => 'TP-Link']);
    $first = Product::factory()->for($brand)->create(['name' => 'Archer C6']);
    $second = Product::factory()->for($brand)->create(['name' => 'Archer C80']);

    expect($first->seoTitle())->toBe('TP-Link Archer C6 Price in Kenya')
        ->and($second->seoTitle())->not->toBe($first->seoTitle());
});

test('product structured data matches the displayed price, currency and availability', function () {
    $product = Product::factory()->create(['price' => 12345.5, 'regular_price' => 12345.5, 'sku' => 'RT-100']);

    $response = $this->get(route('shop.product', $product->slug));
    $schema = productSchema($response->getContent());

    $response->assertSee('12,346');
    expect($schema['name'])->toBe($product->name)
        ->and($schema['sku'])->toBe('RT-100')
        ->and($schema['offers']['price'])->toBe('12345.50')
        ->and($schema['offers']['priceCurrency'])->toBe('KES')
        ->and($schema['offers']['availability'])->toBe('https://schema.org/InStock')
        ->and($schema['offers']['url'])->toBe(route('shop.product', $product->slug))
        ->and($schema['offers']['shippingDetails']['shippingDestination']['addressCountry'])->toBe('KE')
        ->and($schema)->not->toHaveKey('aggregateRating')
        ->and($schema['offers'])->not->toHaveKey('priceSpecification');
});

test('out of stock products stay indexable and are marked out of stock', function () {
    $product = Product::factory()->outOfStock()->create();

    $response = $this->get(route('shop.product', $product->slug));

    $response->assertOk()->assertSee('index, follow', false);
    expect(productSchema($response->getContent())['offers']['availability'])->toBe('https://schema.org/OutOfStock');
});

test('genuine discounts expose the original price as a strikethrough price', function () {
    $product = Product::factory()->onSale()->create(['regular_price' => 10000, 'price' => 8000]);

    $schema = productSchema($this->get(route('shop.product', $product->slug))->getContent());

    expect($schema['offers']['price'])->toBe('8000.00')
        ->and($schema['offers']['priceSpecification']['price'])->toBe('10000.00')
        ->and($schema['offers']['priceSpecification']['priceType'])->toBe('https://schema.org/StrikethroughPrice');
});

test('the offer never advertises free shipping nationwide since it only applies within Nairobi', function () {
    $expensive = Product::factory()->create(['price' => 9000]);

    $response = $this->get(route('shop.product', $expensive->slug));

    expect(productSchema($response->getContent())['offers']['shippingDetails']['shippingRate']['value'])->toBe('300.00');
    $response->assertSee('Free delivery within Nairobi on orders of KES 5,000 or more.');
});

test('product page includes breadcrumb structured data', function () {
    $product = Product::factory()->create();

    $breadcrumbs = collect(jsonLdBlocks($this->get(route('shop.product', $product->slug))->getContent()))->firstWhere('@type', 'BreadcrumbList');

    expect(collect($breadcrumbs['itemListElement'])->pluck('item')->all())
        ->toBe([route('home'), route('shop.category', $product->category->slug), route('shop.product', $product->slug)]);
});

test('a changed product slug permanently redirects from the old url', function () {
    $product = Product::factory()->create(['slug' => 'old-router-slug']);
    $product->update(['slug' => 'new-router-slug']);

    $this->get('/product/old-router-slug')->assertRedirect(route('shop.product', 'new-router-slug'))->assertStatus(301);
    $this->get('/product/new-router-slug')->assertOk();
});

test('unknown and inactive products return 404 instead of redirecting home', function () {
    $inactive = Product::factory()->inactive()->create();

    $this->get('/product/does-not-exist')->assertNotFound();
    $this->get(route('shop.product', $inactive->slug))->assertNotFound();
});

test('product images use the verified local copy, otherwise the original url', function () {
    $asset = MediaAsset::factory()->completed()->create();
    $local = Product::factory()->create(['image_url' => $asset->source_url, 'image_asset_id' => $asset->id]);
    $remote = Product::factory()->create(['image_url' => 'https://cdn.example.com/remote.png']);

    $this->get(route('shop.product', $local->slug))
        ->assertSee('/storage/'.$asset->directory().'/w640.webp', false)
        ->assertSee('srcset=', false)
        ->assertDontSee('src="'.$asset->source_url.'"', false);

    $this->get(route('shop.product', $remote->slug))->assertSee('src="https://cdn.example.com/remote.png"', false);

    config(['media.use_local_images' => false]);
    $this->get(route('shop.product', $local->slug))->assertSee('src="'.$asset->source_url.'"', false);
});

test('non-production environments are not indexable', function () {
    config(['seo.indexable' => false]);
    $product = Product::factory()->create();

    $this->get(route('shop.product', $product->slug))
        ->assertSee('<meta name="robots" content="noindex, nofollow" />', false)
        ->assertDontSee('rel="canonical"', false);

    $this->get('/robots.txt')->assertSee("Disallow: /\n", false);
});

test('account and checkout pages are noindex', function () {
    $this->get(route('cart'))->assertSee('<meta name="robots" content="noindex, nofollow" />', false);
    $this->get(route('login'))->assertSee('<meta name="robots" content="noindex, nofollow" />', false);
});

test('home page publishes organization and website structured data', function () {
    $types = collect(jsonLdBlocks($this->get(route('home'))->getContent()))->pluck('@type');

    expect($types->all())->toContain('OnlineStore', 'WebSite');
});

test('the store contact phone appears in the footer and the organization schema', function () {
    $response = $this->get(route('home'));
    $store = collect(jsonLdBlocks($response->getContent()))->firstWhere('@type', 'OnlineStore');

    expect($store['telephone'])->toBe('+254 711 777 992');
    $response->assertSee('href="tel:+254711777992"', false);
});

test('custom seo and social fields set in admin are shown on the product page', function () {
    $product = Product::factory()->create(['name' => 'Archer C6 Router']);

    Livewire\Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('metaTitle', 'TP-Link Archer C6 Dual Band Router')
        ->set('metaDescription', 'Fast AC1200 Wi-Fi router for Kenyan homes, delivered across Kenya.')
        ->set('ogTitle', 'Upgrade your home Wi-Fi')
        ->set('ogDescription', 'The Archer C6 is now in stock at Solforbs Store.')
        ->call('save')
        ->assertHasNoErrors();

    $this->get(route('shop.product', $product->slug))
        ->assertSee('<title>TP-Link Archer C6 Dual Band Router - '.config('app.name').'</title>', false)
        ->assertSee('<meta name="description" content="Fast AC1200 Wi-Fi router for Kenyan homes, delivered across Kenya." />', false)
        ->assertSee('<meta property="og:title" content="Upgrade your home Wi-Fi" />', false)
        ->assertSee('<meta property="og:description" content="The Archer C6 is now in stock at Solforbs Store." />', false)
        ->assertSee('<meta name="twitter:title" content="Upgrade your home Wi-Fi" />', false);
});

test('social tags fall back to the seo title and description when not customised', function () {
    $product = Product::factory()->create(['meta_title' => 'Custom Search Title', 'meta_description' => 'Custom search description.']);

    $this->get(route('shop.product', $product->slug))
        ->assertSee('<meta property="og:title" content="Custom Search Title - '.config('app.name').'" />', false)
        ->assertSee('<meta property="og:description" content="Custom search description." />', false);
});

test('clearing the seo fields returns to the automatic text', function () {
    $product = Product::factory()->create(['meta_title' => 'Old Title', 'og_title' => 'Old Social']);

    Livewire\Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('metaTitle', '  ')
        ->set('ogTitle', '')
        ->call('save');

    expect($product->fresh())
        ->meta_title->toBeNull()
        ->og_title->toBeNull()
        ->and($product->fresh()->seoTitle())->toBe($product->fresh()->automaticSeoTitle());
});

test('overlong seo fields are rejected', function (string $field, int $length) {
    $product = Product::factory()->create();

    Livewire\Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set($field, str_repeat('a', $length))
        ->call('save')
        ->assertHasErrors($field);
})->with([
    ['metaTitle', 71],
    ['metaDescription', 161],
    ['ogTitle', 96],
    ['ogDescription', 201],
]);
