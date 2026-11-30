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
     * A finished site survey on an approved order.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->status(OrderStatus::Approved),
            'scheduled_at' => now()->subDays(2)->setTime(9, 0),
            'surveyed_at' => now()->subDay()->setTime(10, 0),
            'fee' => 50_000,
            'fee_deducted' => true,
            'findings' => fake()->paragraph(),
        ];
    }
}
