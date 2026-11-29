<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Worker>
 */
class WorkerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'worker_type_id' => WorkerType::factory(),
            'experience_years' => fake()->numberBetween(0, 40),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Worker $worker): void {
            $worker->districts()->attach(District::factory()->create());
        });
    }
}
