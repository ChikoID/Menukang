<?php

namespace Database\Factories;

use App\Models\ChangeRequest;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChangeRequest>
 */
class ChangeRequestFactory extends Factory
{
    /**
     * A change proposed by the worker on an agreed order, waiting for the customer.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->agreed(),
            'title' => 'Kerusakan tersembunyi: '.fake()->words(2, true),
            'reason' => fake()->sentence(14),
            'amount' => fake()->numberBetween(1, 10) * 50_000,
            'extra_days' => fake()->optional()->numberBetween(1, 3),
            'photo_path' => null,
            'status' => ChangeRequest::PENDING,
            'responded_at' => null,
        ];
    }
}
