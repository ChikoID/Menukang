<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
     * @return HasMany<Portfolio, $this>
     */
    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }
}
