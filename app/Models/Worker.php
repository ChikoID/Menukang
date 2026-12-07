<?php

namespace App\Models;

use App\Support\Haversine;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

#[Fillable(['user_id', 'worker_type_id', 'experience_years', 'description', 'status'])]
class Worker extends Model
{
    use HasFactory, Notifiable;

    protected $casts = [
        'experience_years' => 'integer',
        'status' => 'string',
        'verified_at' => 'datetime',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOfType(Builder $query, int $workerTypeId): Builder
    {
        return $query->where('worker_type_id', $workerTypeId);
    }

    public function scopeServesDistrict(Builder $query, int $districtId): Builder
    {
        return $query->whereHas('districts', function (Builder $districts) use ($districtId): void {
            $districts->whereKey($districtId);
        });
    }

    /**
     * Workers whose service area reaches the given point.
     *
     * A served district reaches the point when its service radius (km, from the district
     * centre) covers the Haversine distance to the point. A served district without a
     * radius only reaches points inside that district, approximated as "the district
     * whose centre is nearest to the point". Distances are computed in PHP; the query
     * only compares them with the stored radius, so pagination stays in the database.
     */
    public function scopeReachesLocation(Builder $query, float $latitude, float $longitude): Builder
    {
        $kilometersByDistrict = District::query()
            ->get(['id', 'latitude', 'longitude'])
            ->mapWithKeys(fn (District $district): array => [
                $district->id => Haversine::distanceKm($latitude, $longitude, (float) $district->latitude, (float) $district->longitude),
            ]);

        if ($kilometersByDistrict->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        $homeDistrictId = $kilometersByDistrict->sort()->keys()->first();

        return $query->whereHas('districts', function (Builder $districts) use ($kilometersByDistrict, $homeDistrictId): void {
            $districts->where(function (Builder $reach) use ($kilometersByDistrict, $homeDistrictId): void {
                $reach->where(fn (Builder $withoutRadius) => $withoutRadius
                    ->where('districts.id', $homeDistrictId)
                    ->whereNull('district_worker.service_radius_km'));

                foreach ($kilometersByDistrict as $districtId => $kilometers) {
                    $reach->orWhere(fn (Builder $withinRadius) => $withinRadius
                        ->where('districts.id', $districtId)
                        ->where('district_worker.service_radius_km', '>=', $kilometers));
                }
            });
        });
    }

    /**
     * Haversine distance (km) from the given point to the worker: to the worker's own
     * map point when set, otherwise to the nearest centre of the districts they serve.
     * Expects `user` and `districts` to be loaded.
     */
    public function distanceFrom(float $latitude, float $longitude): ?float
    {
        if ($this->user?->hasLocation()) {
            return Haversine::distanceKm($latitude, $longitude, $this->user->latitude, $this->user->longitude);
        }

        return $this->districts
            ->map(fn (District $district): float => Haversine::distanceKm($latitude, $longitude, (float) $district->latitude, (float) $district->longitude))
            ->min();
    }

    public function scopeMinExperience(Builder $query, int $years): Builder
    {
        return $query->where('experience_years', '>=', $years);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->whereNotNull('verified_at');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<WorkerType, $this>
     */
    public function workerType(): BelongsTo
    {
        return $this->belongsTo(WorkerType::class);
    }

    /**
     * @return BelongsToMany<District, $this>
     */
    public function districts(): BelongsToMany
    {
        return $this->belongsToMany(District::class)
            ->withPivot('service_radius_km');
    }

    /**
     * Orders sent to this worker.
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Customer reviews of completed orders.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<Portfolio, $this>
     */
    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    /**
     * @return HasOne<Portfolio, $this>
     */
    public function latestPortfolio(): HasOne
    {
        return $this->hasOne(Portfolio::class)->latestOfMany();
    }
}
