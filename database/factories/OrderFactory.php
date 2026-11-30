<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->state(['role' => 'pelanggan']),
            'worker_id' => Worker::factory()->state(['status' => 'active']),
            'title' => ucfirst(fake()->words(3, true)),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),
            'latitude' => fake()->latitude(0.45, 0.65),
            'longitude' => fake()->longitude(101.38, 101.55),
            'scheduled_date' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'status' => OrderStatus::Pending,
        ];
    }

    public function status(OrderStatus $status): static
    {
        return $this->state(fn (array $attributes) => ['status' => $status]);
    }

    /**
     * An order whose scope, price, down payment, and material arrangement are recorded.
     */
    public function agreed(): static
    {
        return $this->state(function (array $attributes) {
            $agreedPrice = fake()->numberBetween(10, 100) * 50_000;

            return [
                'status' => OrderStatus::Agreed,
                'agreed_price' => $agreedPrice,
                'down_payment' => intdiv($agreedPrice, 2),
                'material_by' => fake()->randomElement(array_keys(Order::MATERIAL_BY)),
            ];
        });
    }

    /**
     * An order placed on behalf of someone else, who is the contact at the job location.
     */
    public function forSomeoneElse(): static
    {
        return $this->state(fn (array $attributes) => [
            'contact_name' => fake('id_ID')->name(),
            'contact_phone' => '08'.fake()->numerify('##########'),
        ]);
    }
}
