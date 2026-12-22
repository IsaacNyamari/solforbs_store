<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Refund>
 */
class RefundFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->paid(),
            'payment_id' => fn (array $attributes) => Payment::query()->firstOrCreate(
                ['order_id' => $attributes['order_id']],
                ['reference' => 'PSK-'.Str::upper(Str::random(10)), 'amount' => 1000, 'status' => 'success'],
            )->id,
            'reference' => 'RF-'.Str::upper(Str::random(12)),
            'percentage' => 100,
            'amount' => 1000,
            'currency' => 'KES',
            'status' => Refund::STATUS_PENDING,
            'reason' => fake()->sentence(),
        ];
    }
}
