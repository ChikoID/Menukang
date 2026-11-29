<?php

namespace Database\Factories;

use App\Models\PriceReference;
use App\Models\WorkerType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceReference>
 */
class PriceReferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $minPrice = fake()->numberBetween(5, 50) * 10_000;

        return [
            'worker_type_id' => WorkerType::factory(),
            'name' => ucfirst(fake()->unique()->words(3, true)),
            'unit' => fake()->randomElement(array_keys(PriceReference::UNITS)),
            'min_price' => $minPrice,
            'max_price' => $minPrice + fake()->numberBetween(1, 20) * 10_000,
            'includes_material' => fake()->boolean(),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    /**
     * Acuan harga yang tidak ditampilkan.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
