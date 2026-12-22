<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word().' '.fake()->word();

        return [
            'external_id' => fake()->unique()->numberBetween(1000, 999999),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'image_url' => null,
        ];
    }
}
