<?php

test('shop pages include the cookie consent banner with a policy link', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('We use cookies')
        ->assertSee('Accept all')
        ->assertSee('Essential only')
        ->assertSee(route('cookies'), false);
});

test('the cookie policy page lists the cookies and offers cookie settings', function () {
    $this->get(route('cookies'))
        ->assertOk()
        ->assertSee('Cookie Policy')
        ->assertSee('Essential cookies')
        ->assertSee('Analytics cookies')
        ->assertSee('open-cookie-settings', false);
});

test('google analytics defaults to denied consent until the visitor accepts', function () {
    config(['seo.google_analytics_id' => 'G-TEST123']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee("gtag('consent', 'default'", false)
        ->assertSee("ad_storage: 'denied'", false);
});
