<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('shows active featured workers with their latest portfolio and review details', function () {
    $featuredWorker = Worker::factory()
        ->for(User::factory()->state(['name' => 'Tukang Unggulan']))
        ->create([
            'status' => 'active',
            'experience_years' => 20,
        ]);
    $featuredWorker->forceFill(['verified_at' => now()])->save();

    Portfolio::factory()->for($featuredWorker)->create(['title' => 'Portofolio lama']);
    Portfolio::factory()->for($featuredWorker)->create(['title' => 'Renovasi rumah terbaru']);

    $completedOrder = Order::factory()
        ->for($featuredWorker)
        ->status(OrderStatus::Completed)
        ->create();
    Review::factory()->for($completedOrder)->create(['rating' => 5]);

    Worker::factory()
        ->for(User::factory()->state(['name' => 'Tukang Kedua']))
        ->create(['status' => 'active', 'experience_years' => 15]);
    Worker::factory()
        ->for(User::factory()->state(['name' => 'Tukang Ketiga']))
        ->create(['status' => 'active', 'experience_years' => 10]);
    Worker::factory()
        ->for(User::factory()->state(['name' => 'Tukang Keempat']))
        ->create(['status' => 'active', 'experience_years' => 5]);
    Worker::factory()
        ->for(User::factory()->state(['name' => 'Tukang Nonaktif']))
        ->create(['status' => 'inactive', 'experience_years' => 40]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertViewIs('landing.index')
        ->assertSee('Tukang Unggulan')
        ->assertSee('Renovasi rumah terbaru')
        ->assertDontSee('Portofolio lama')
        ->assertSee('Tukang Kedua')
        ->assertSee('Tukang Ketiga')
        ->assertDontSee('Tukang Keempat')
        ->assertDontSee('Tukang Nonaktif')
        ->assertSee('5.0')
        ->assertSee('Belum ada ulasan')
        ->assertSee('aria-label="Profil terverifikasi"', false)
        ->assertSee(route('workers.show', $featuredWorker));
});
