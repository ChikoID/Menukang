<?php

use App\Enums\OrderStatus;
use App\Models\Review;
use App\Models\Worker;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('shows worker ratings and completed work on the profile', function () {
    $worker = Worker::factory()->create(['status' => 'active']);
    $worker->user->update(['name' => 'Rudi Tukang']);

    $review = Review::factory()
        ->forWorker($worker)
        ->create([
            'rating' => 5,
            'comment' => 'Pekerjaan rapi dan selesai tepat waktu.',
        ]);
    $review->customer->update(['name' => 'Budi Santoso']);

    $response = $this->get(route('workers.show', $worker));

    $response->assertOk()
        ->assertSeeText('Cari Tukang')
        ->assertSeeText('Masuk')
        ->assertSeeText('Daftar')
        ->assertSeeText('Rudi Tukang')
        ->assertSeeText('5.0')
        ->assertSeeText('1')
        ->assertSeeText('Pekerjaan selesai')
        ->assertSeeText('Budi S.')
        ->assertSeeText('Pekerjaan rapi dan selesai tepat waktu.');
});

it('seeds three reviews per worker without adding duplicates on reruns', function () {
    $seeder = app(DemoSeeder::class);
    $seeder->run();

    $reviewCount = Review::query()->count();
    $reviewCountsPerWorker = Worker::query()
        ->withCount('reviews')
        ->get()
        ->pluck('reviews_count')
        ->unique()
        ->values()
        ->all();

    $seeder->run();

    expect($reviewCountsPerWorker)->toBe([3])
        ->and(Review::query()->count())->toBe($reviewCount)
        ->and(Review::query()->whereHas('order', fn ($query) => $query->where('status', '!=', OrderStatus::Completed->value))->exists())
        ->toBeFalse();
});
