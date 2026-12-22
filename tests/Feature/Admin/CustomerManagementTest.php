<?php

use App\Models\Order;
use App\Models\User;

test('admin can view the customer list', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create(['name' => 'Jane Shopper']);

    $response = $this->actingAs($admin)->get(route('admin.customers.index'));

    $response->assertOk();
    $response->assertSee('Jane Shopper');
});

test('admin can view a customer profile with their orders', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();
    $order = Order::factory()->paid()->create(['user_id' => $customer->id, 'order_number' => 'ORD-CUSTOMER-TEST']);

    $response = $this->actingAs($admin)->get(route('admin.customers.show', $customer));

    $response->assertOk();
    $response->assertSee($order->order_number);
});

test('viewing an admin as a customer profile returns 404', function () {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.customers.show', $otherAdmin));

    $response->assertNotFound();
});

test('non admins cannot access customer management', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.customers.index'));

    $response->assertForbidden();
});
