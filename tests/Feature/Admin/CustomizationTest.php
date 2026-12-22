<?php

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

test('admin can update the homepage banner', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.customization')
        ->set('heroTitle', 'Custom Hero Title')
        ->set('heroSubtitle', 'Custom subtitle text')
        ->call('save');

    expect(Setting::get('hero_title'))->toBe('Custom Hero Title');

    $response = $this->get(route('home'));
    $response->assertSee('Custom Hero Title');
});

test('admin can reset the banner to defaults', function () {
    $admin = User::factory()->admin()->create();
    Setting::set('hero_title', 'Custom Hero Title');

    Livewire::actingAs($admin)
        ->test('pages::admin.customization')
        ->call('resetToDefaults');

    expect(Setting::get('hero_title'))->toBeNull();
});

test('non admins cannot access customization', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.customization'));

    $response->assertForbidden();
});

test('admin can update footer content and contact phone', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.customization')
        ->set('contactPhone', '+254712345678')
        ->set('footerDescription', 'Custom footer blurb')
        ->call('save');

    expect(Setting::get('contact_phone'))->toBe('+254712345678');
    expect(Setting::get('footer_description'))->toBe('Custom footer blurb');

    $response = $this->get(route('home'));
    $response->assertSee('+254712345678');
    $response->assertSee('Custom footer blurb');
});

test('category pages fall back to the configured description template when no import exists', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Routers', 'description' => null]);

    Livewire::actingAs($admin)
        ->test('pages::admin.customization')
        ->set('categoryDescriptionTemplate', 'Buy {category} at {store} today.')
        ->call('save');

    Livewire::test('pages::shop.products', ['category' => $category])
        ->assertSee('Buy Routers at '.config('app.name').' today.');
});

test('editing the customizer previews live without publishing', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.customization')
        ->set('heroTitle', 'Unpublished Draft Title');

    $preview = $this->actingAs($admin)->get(route('home', ['customize_preview' => 1]));
    $preview->assertSee('Unpublished Draft Title');

    expect(Setting::get('hero_title'))->toBeNull();

    $live = $this->actingAs($admin)->get(route('home'));
    $live->assertDontSee('Unpublished Draft Title');
});
