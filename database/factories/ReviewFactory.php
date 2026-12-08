<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Review;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * A review for a completed order; worker and customer are taken from that order.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->status(OrderStatus::Completed),
            'worker_id' => fn (array $attributes) => Order::find($attributes['order_id'])->worker_id,
            'customer_id' => fn (array $attributes) => Order::find($attributes['order_id'])->customer_id,
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->sentence(12),
        ];
    }

    public function forWorker(Worker $worker): static
    {
        return $this->state(fn (array $attributes): array => [
            'order_id' => Order::factory()
                ->for($worker)
                ->status(OrderStatus::Completed),
        ]);
    }
}
