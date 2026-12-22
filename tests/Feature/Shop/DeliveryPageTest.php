<?php

beforeEach(function () {
    config(['seo.indexable' => true]);
});

test('delivery page shows the fees the checkout actually charges', function () {
    config([
        'shop.shipping.free_threshold' => 7000,
        'shop.shipping.zones.nairobi.fee' => 250,
        'shop.shipping.zones.outside_nairobi.fee' => 450,
    ]);

    $this->get(route('delivery'))
        ->assertOk()
        ->assertSeeInOrder(['Within Nairobi', 'KES 250', 'free on orders of KES 7,000 or more', 'Outside Nairobi', 'KES 450']);
});

test('unconfigured delivery areas return 404', function () {
    $this->get(route('delivery.area', 'garissa'))->assertNotFound();
});

test('service area pages are only indexable when they have their own content', function () {
    config(['shop.service_areas' => [
        'nakuru' => ['name' => 'Nakuru', 'intro' => 'We deliver across Nakuru town, including Milimani and Section 58.'],
        'thika' => ['name' => 'Thika'],
    ]]);

    $this->get(route('delivery.area', 'nakuru'))
        ->assertOk()
        ->assertSee('Delivery to Nakuru')
        ->assertSee('index, follow', false);

    $this->get(route('delivery.area', 'thika'))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, follow" />', false);

    $this->get(route('sitemap.static'))
        ->assertSee(route('delivery.area', 'nakuru'), false)
        ->assertDontSee(route('delivery.area', 'thika'), false);
});
