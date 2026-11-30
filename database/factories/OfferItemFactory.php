<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\OfferItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfferItem>
 */
class OfferItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),
            'description' => ucfirst(fake()->words(3, true)),
            'quantity' => fake()->numberBetween(1, 5),
            'unit_price' => fake()->numberBetween(1, 40) * 25_000,
            'position' => 0,
        ];
    }
}
