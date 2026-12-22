<?php

use App\Models\Category;
use App\Models\Product;

test('home page displays active products but not inactive ones', function () {
    $category = Category::factory()->create();
    $active = Product::factory()->for($category)->create(['name' => 'Visible Gadget']);
    $inactive = Product::factory()->for($category)->inactive()->create(['name' => 'Hidden Gadget']);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee($active->name);
    $response->assertDontSee($inactive->name);
});
