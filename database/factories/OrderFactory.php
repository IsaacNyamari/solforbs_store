<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 500, 50000);
        $shipping = fake()->randomElement([0, 300]);

        return [
            'order_number' => 'ORD-'.now()->format('ymd').strtoupper(Str::random(6)),
            'user_id' => null,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_gateway' => 'paystack',
            'payment_reference' => null,
            'currency' => 'KES',
            'subtotal' => $subtotal,
            'shipping_fee' => $shipping,
            'total' => $subtotal + $shipping,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->e164PhoneNumber(),
            'shipping_address' => fake()->address(),
            'notes' => null,
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'processing',
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);
    }
}
