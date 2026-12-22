<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word().' '.fake()->word().' '.fake()->word();
        $price = fake()->randomFloat(2, 500, 50000);

        return [
            'external_id' => fake()->unique()->numberBetween(1000, 999999),
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 999999),
            'sku' => strtoupper(fake()->bothify('??-####')),
            'short_description' => '<ul><li>'.fake()->sentence().'</li></ul>',
            'description' => '<p>'.fake()->paragraph().'</p>',
            'price' => $price,
            'regular_price' => $price,
            'sale_price' => null,
            'on_sale' => false,
            'currency' => 'KES',
            'image_url' => null,
            'average_rating' => 0,
            'review_count' => 0,
            'stock_quantity' => 100,
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            $regularPrice = (float) $attributes['regular_price'];

            return [
                'on_sale' => true,
                'price' => round($regularPrice * 0.8, 2),
            ];
        });
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
