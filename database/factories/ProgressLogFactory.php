<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\ProgressLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgressLog>
 */
class ProgressLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->agreed(),
            'user_id' => null,
            'kind' => ProgressLog::UPDATE,
            'title' => ucfirst(fake()->words(4, true)),
            'note' => fake()->sentence(12),
            'photo_path' => null,
        ];
    }
}
