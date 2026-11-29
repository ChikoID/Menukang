<?php

namespace Database\Factories;

use App\Models\Portfolio;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'worker_id' => Worker::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'photo' => 'demo/portfolios/portfolio-01.jpg',
        ];
    }
}
