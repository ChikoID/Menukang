<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Offer;
use App\Models\OfferItem;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    /**
     * An offer waiting for the customer's approval, on an approved order.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->status(OrderStatus::Approved),
            'down_payment' => 0,
            'material_by' => fake()->randomElement(array_keys(Order::MATERIAL_BY)),
            'estimated_days' => fake()->numberBetween(1, 14),
            'notes' => fake()->sentence(),
            'approved_at' => null,
        ];
    }

    /**
     * Add item rows (description => [quantity, unit price]); defaults to two typical rows.
     *
     * @param  array<string, array{0: int, 1: int}>  $rows
     */
    public function withItems(array $rows = ['Jasa tukang' => [2, 150_000], 'Material' => [1, 300_000]]): static
    {
        return $this->afterCreating(function (Offer $offer) use ($rows): void {
            $position = 0;

            foreach ($rows as $description => [$quantity, $unitPrice]) {
                OfferItem::factory()->for($offer)->create([
                    'description' => $description,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'position' => $position++,
                ]);
            }
        });
    }
}
