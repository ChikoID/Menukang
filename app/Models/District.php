<?php

namespace App\Models;

use App\Support\Haversine;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'latitude', 'longitude'])]
class District extends Model
{
    use HasFactory;

    /**
     * Margin (degrees, about 9 km) added around the outermost district centres, so the
     * whole district area fits inside the service bounds, not only its centre point.
     */
    public const SERVICE_BOUNDS_MARGIN = 0.08;

    /**
     * Fallback bounds of Pekanbaru, used while the districts table is still empty.
     *
     * @var array{south: float, west: float, north: float, east: float}
     */
    public const PEKANBARU_BOUNDS = ['south' => 0.38, 'west' => 101.30, 'north' => 0.72, 'east' => 101.62];

    /**
     * The area Menukang serves (Pekanbaru): the box around all district centres plus a margin.
     *
     * @return array{south: float, west: float, north: float, east: float}
     */
    public static function serviceBounds(): array
    {
        $extent = static::query()
            ->selectRaw('MIN(latitude) as south, MAX(latitude) as north, MIN(longitude) as west, MAX(longitude) as east')
            ->first();

        if ($extent?->south === null) {
            return self::PEKANBARU_BOUNDS;
        }

        return [
            'south' => round((float) $extent->south - self::SERVICE_BOUNDS_MARGIN, 7),
            'west' => round((float) $extent->west - self::SERVICE_BOUNDS_MARGIN, 7),
            'north' => round((float) $extent->north + self::SERVICE_BOUNDS_MARGIN, 7),
            'east' => round((float) $extent->east + self::SERVICE_BOUNDS_MARGIN, 7),
        ];
    }

    /**
     * Whether a point lies inside the service bounds.
     *
     * @param  array{south: float, west: float, north: float, east: float}  $bounds
     */
    public static function boundsContain(array $bounds, float $latitude, float $longitude): bool
    {
        return $latitude >= $bounds['south'] && $latitude <= $bounds['north']
            && $longitude >= $bounds['west'] && $longitude <= $bounds['east'];
    }

    /**
     * The district whose centre is nearest to the point (Haversine), or null when there are none.
     */
    public static function nearestTo(float $latitude, float $longitude): ?self
    {
        return static::query()
            ->get(['id', 'name', 'latitude', 'longitude'])
            ->sortBy(fn (self $district): float => Haversine::distanceKm($latitude, $longitude, (float) $district->latitude, (float) $district->longitude))
            ->first();
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
