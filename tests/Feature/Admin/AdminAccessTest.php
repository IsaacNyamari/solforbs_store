<?php

use App\Models\User;

test('guests cannot access the admin panel', function () {
    $response = $this->get(route('admin.dashboard'));
    $response->assertRedirect(route('login'));
});

test('regular customers cannot access the admin panel', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.dashboard'));

    $response->assertForbidden();
});

test('admins can access the admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
});
