<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Survey;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Survey>
 */
class SurveyFactory extends Factory
{
    /**
     * A finished survey on an approved order, with a price offer.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quotedPrice = fake()->numberBetween(10, 100) * 50_000;

        return [
            'order_id' => Order::factory()->status(OrderStatus::Approved),
            'scheduled_at' => now()->subDays(2)->setTime(9, 0),
            'surveyed_at' => now()->subDay()->setTime(10, 0),
            'fee' => 50_000,
            'fee_deducted' => true,
            'findings' => fake()->paragraph(),
            'quoted_price' => $quotedPrice,
            'quoted_down_payment' => intdiv($quotedPrice, 2),
            'material_by' => fake()->randomElement(array_keys(Order::MATERIAL_BY)),
            'estimated_days' => fake()->numberBetween(1, 14),
        ];
    }

    /**
     * Survey scheduled or done, but the worker has not made an offer yet.
     */
    public function withoutOffer(): static
    {
        return $this->state(fn (array $attributes) => [
            'quoted_price' => null,
            'quoted_down_payment' => null,
            'material_by' => null,
            'estimated_days' => null,
        ]);
    }
}
