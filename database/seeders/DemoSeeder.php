<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoSeeder extends Seeder
{
    private const EXPECTED_ACTIVE_WORKERS = 25;

    private const REVIEWS_PER_WORKER = 6;

    /**
     * Create the demo workers, service areas, and portfolio photos.
     */
    public function run(): void
    {
        $data = require database_path('data/demo.php');
        $activeWorkerCount = collect($data['workers'])
            ->where('is_active', true)
            ->count();

        if ($activeWorkerCount !== self::EXPECTED_ACTIVE_WORKERS) {
            throw new RuntimeException(sprintf(
                'Demo data must contain exactly %d active workers; %d found.',
                self::EXPECTED_ACTIVE_WORKERS,
                $activeWorkerCount,
            ));
        }

        if (WorkerType::query()->doesntExist()) {
            $this->call(WorkerTypeSeeder::class);
        }

        if (District::query()->doesntExist()) {
            $this->call(DistrictSeeder::class);
        }

        $workerTypes = WorkerType::query()->get()->keyBy('name');
        $districts = District::query()->get()->keyBy('name');
        $password = Hash::make('password');

        DB::transaction(function () use ($data, $districts, $password, $workerTypes): void {
            Worker::query()->where('status', 'active')->update(['status' => 'inactive']);

            foreach ($data['workers'] as $index => $workerData) {
                $workerType = $workerTypes->get($workerData['worker_type']);
                $district = $districts->get($workerData['district']);

                if ($workerType === null || $district === null) {
                    throw new RuntimeException(sprintf(
                        'Demo worker "%s" references an unknown worker type or district.',
                        $workerData['name'],
                    ));
                }

                $user = User::query()->updateOrCreate(
                    ['email' => $workerData['email']],
                    [
                        'name' => $workerData['name'],
                        'password' => $password,
                        'role' => 'tukang',
                        'phone' => $workerData['phone'],
                        'address' => $workerData['address'],
                        'photo' => $workerData['photo'],
                        'district_id' => $district->id,
                        'latitude' => $workerData['latitude'] ?? null,
                        'longitude' => $workerData['longitude'] ?? null,
                    ],
                );

                if ($user->email_verified_at === null) {
                    $user->forceFill(['email_verified_at' => now()])->save();
                }

                $worker = $user->worker()->updateOrCreate(
                    [],
                    [
                        'worker_type_id' => $workerType->id,
                        'experience_years' => $workerData['experience'],
                        'description' => $workerData['description'],
                        'status' => $workerData['is_active'] ? 'active' : 'inactive',
                    ],
                );

                $worker->districts()->sync([$district->id]);

                $portfolioNumber = ($index % 25) + 1;
                $portfolioPhoto = 'demo/portfolios/portfolio-0'.$portfolioNumber.'.jpg';
                $portfolioTitle = 'Hasil pekerjaan '.$workerData['worker_type'];

                Portfolio::query()->updateOrCreate(
                    [
                        'worker_id' => $worker->id,
                        'title' => $portfolioTitle,
                    ],
                    [
                        'description' => 'Contoh hasil pekerjaan di Kecamatan '.$district->name.'.',
                        'photo' => $portfolioPhoto,
                    ],
                );

                $reviewsToCreate = self::REVIEWS_PER_WORKER - $worker->reviews()->count();

                if ($reviewsToCreate > 0) {
                    Review::factory()
                        ->forWorker($worker)
                        ->count($reviewsToCreate)
                        ->create();
                }
            }
        });
    }
}
