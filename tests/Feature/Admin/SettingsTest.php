<?php

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\EnvironmentSettingsService;
use App\Services\SitemapGenerator;
use Livewire\Livewire;

beforeEach(function () {
    // Point the service at a throwaway file so these tests never touch the real .env.
    $this->envPath = sys_get_temp_dir().'/test_settings_'.uniqid().'.env';
    file_put_contents($this->envPath, "APP_NAME=Laravel\nAPP_KEY=base64:secret\nAPP_DEBUG=false\n");
    $this->app->instance(EnvironmentSettingsService::class, new EnvironmentSettingsService($this->envPath));
});

afterEach(function () {
    if (file_exists($this->envPath)) {
        unlink($this->envPath);
    }
});

test('admin can update general settings', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('tab', 'general')
        ->set('appName', 'My Store')
        ->set('appUrl', 'https://mystore.test')
        ->call('saveGeneral');

    $env = $this->app->make(EnvironmentSettingsService::class);
    expect($env->get('APP_NAME'))->toBe('My Store');
    expect($env->get('APP_URL'))->toBe('https://mystore.test');
});

test('admin can update paystack settings', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('paystackPublicKey', 'pk_test_123')
        ->set('paystackSecretKey', 'sk_test_456')
        ->call('savePaystack');

    $env = $this->app->make(EnvironmentSettingsService::class);
    expect($env->get('PAYSTACK_PUBLIC_KEY'))->toBe('pk_test_123');
    expect($env->get('PAYSTACK_SECRET_KEY'))->toBe('sk_test_456');
});

test('the advanced env editor refuses to change protected keys', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('advancedKey', 'APP_KEY')
        ->set('advancedValue', 'base64:hacked')
        ->call('saveAdvanced')
        ->assertHasErrors('advancedKey');

    $env = $this->app->make(EnvironmentSettingsService::class);
    expect($env->get('APP_KEY'))->toBe('base64:secret');
});

test('non admins cannot access settings', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.settings'));

    $response->assertForbidden();
});

test('admin can save seo settings, pasting full verification meta tags', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('tab', 'seo')
        ->set('seoIndexable', true)
        ->set('googleSiteVerification', '<meta name="google-site-verification" content="abc123_XYZ-9" />')
        ->set('bingSiteVerification', 'BING0123456789')
        ->set('googleAnalyticsId', 'g-abc123')
        ->set('organizationLogo', 'https://store.example.com/logo.png')
        ->set('socialProfiles', "https://www.facebook.com/store\n\nhttps://www.instagram.com/store")
        ->set('itemCondition', 'NewCondition')
        ->call('saveSeo')
        ->assertHasNoErrors();

    $env = $this->app->make(EnvironmentSettingsService::class);
    expect($env->get('SEO_INDEXABLE'))->toBe('true')
        ->and($env->get('GOOGLE_SITE_VERIFICATION'))->toBe('abc123_XYZ-9')
        ->and($env->get('BING_SITE_VERIFICATION'))->toBe('BING0123456789')
        ->and($env->get('GOOGLE_ANALYTICS_ID'))->toBe('G-ABC123')
        ->and($env->get('SEO_SAME_AS'))->toBe('https://www.facebook.com/store,https://www.instagram.com/store')
        ->and($env->get('SEO_ITEM_CONDITION'))->toBe('NewCondition');
});

test('invalid seo settings are rejected without saving', function (string $field, string $value) {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('tab', 'seo')
        ->set($field, $value)
        ->call('saveSeo')
        ->assertHasErrors($field);

    expect($this->app->make(EnvironmentSettingsService::class)->get('SEO_INDEXABLE'))->toBeNull();
})->with([
    'analytics id' => ['googleAnalyticsId', 'UA-12345-1'],
    'logo url' => ['organizationLogo', 'not a url'],
    'social profile' => ['socialProfiles', "https://ok.example.com\njavascript:alert(1)"],
    'item condition' => ['itemCondition', 'BrandNew'],
    'verification code' => ['googleSiteVerification', 'abc"><script>'],
]);

test('admin can regenerate sitemaps from the seo tab', function () {
    $admin = User::factory()->admin()->create();
    Product::factory()->count(2)->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.settings')
        ->set('tab', 'seo')
        ->call('regenerateSitemaps')
        ->assertSee(route('sitemap.products', 1));

    $summary = app(SitemapGenerator::class)->lastSummary();
    expect($summary['products-1']['urls'])->toBe(2)
        ->and(Setting::get(SitemapGenerator::LAST_GENERATED_SETTING))->not->toBeNull();
});
