<?php

namespace Database\Factories;

use App\Models\Survey;
use App\Models\TechnicalNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TechnicalNote>
 */
class TechnicalNoteFactory extends Factory
{
    /**
     * An advice note the customer has not acknowledged yet.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'survey_id' => Survey::factory(),
            'title' => ucfirst(fake()->words(4, true)),
            'body' => fake()->sentence(16),
            'risk_level' => fake()->randomElement(array_keys(TechnicalNote::RISK_LEVELS)),
            'acknowledged_at' => null,
        ];
    }

    public function acknowledged(): static
    {
        return $this->state(fn (array $attributes) => [
            'acknowledged_at' => now(),
        ]);
    }
}
