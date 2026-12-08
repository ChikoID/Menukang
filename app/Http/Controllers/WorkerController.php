<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\District;
use App\Models\Worker;
use App\Models\WorkerType;
use App\Support\Haversine;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkerController extends Controller
{
    /**
     * Spread (in degrees, about 280 m) for workers placed at a district centre, so
     * several workers in the same district do not sit on exactly the same pin.
     */
    private const APPROXIMATE_PIN_SPREAD = 0.0025;

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'integer', 'exists:worker_types,id'],
            'district' => ['nullable', 'integer', 'exists:districts,id'],
            'min_experience' => ['nullable', 'integer', 'min:0', 'max:80'],
            'verified' => ['sometimes', 'boolean'],
            'reach' => ['sometimes', 'boolean'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'loc' => ['nullable', Rule::in(['device', 'map'])],
            'tab' => ['nullable', Rule::in(['list', 'map'])],
        ]);

        $serviceBounds = District::serviceBounds();
        $origin = $this->resolveOrigin($request, $validated);
        $originOutsideArea = $origin !== null
            && ! District::boundsContain($serviceBounds, $origin['latitude'], $origin['longitude']);

        if ($originOutsideArea) {
            $origin = null;
        } elseif ($origin !== null) {
            $origin['district'] = District::nearestTo($origin['latitude'], $origin['longitude'])?->name;
        }

        $reach = array_key_exists('reach', $validated)
            ? $request->boolean('reach')
            : $request->filled('lat') && $request->filled('lng');
        $filterByReach = $reach && $origin !== null;

        /** The list and the map share the same filters. */
        $filteredWorkers = Worker::query()
            ->active()
            ->when($request->filled('type'), fn (Builder $query) => $query->ofType((int) $validated['type']))
            ->when($request->filled('district'), fn (Builder $query) => $query->servesDistrict((int) $validated['district']))
            ->when($request->filled('min_experience'), fn (Builder $query) => $query->minExperience((int) $validated['min_experience']))
            ->when($request->boolean('verified'), fn (Builder $query) => $query->verified())
            ->when($filterByReach, fn (Builder $query) => $query->reachesLocation($origin['latitude'], $origin['longitude']))
            ->with(['user', 'workerType', 'districts', 'latestPortfolio:id,worker_id,title,photo'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('verified_at')
            ->orderByDesc('experience_years');

        $workers = (clone $filteredWorkers)->paginate(12)->withQueryString();

        /** @var array<int, float|null> $distances Kilometres from the origin, keyed by worker id. */
        $distances = $origin === null ? [] : $workers->getCollection()
            ->mapWithKeys(fn (Worker $worker): array => [
                $worker->id => $worker->distanceFrom($origin['latitude'], $origin['longitude']),
            ])
            ->all();

        // The map shows every filtered worker, not only the current page.
        $mapWorkers = (clone $filteredWorkers)->get()
            ->map(fn (Worker $worker): ?array => $this->mapMarker($worker, $origin))
            ->filter()
            ->values()
            ->all();

        return view('workers.index', [
            'workers' => $workers,
            'workerTypes' => WorkerType::query()->orderBy('name')->get(['id', 'name']),
            'districts' => District::query()->orderBy('name')->get(['id', 'name']),
            'mapWorkers' => $mapWorkers,
            'origin' => $origin,
            'originOutsideArea' => $originOutsideArea,
            'serviceBounds' => $serviceBounds,
            'distances' => $distances,
            'reachIgnored' => $reach && $origin === null,
            'tab' => $validated['tab'] ?? 'list',
            'filters' => [
                'type' => $validated['type'] ?? '',
                'district' => $validated['district'] ?? '',
                'min_experience' => $validated['min_experience'] ?? '',
                'verified' => $request->boolean('verified'),
                'reach' => $reach,
                'lat' => $request->filled('lat') ? (string) $validated['lat'] : '',
                'lng' => $request->filled('lng') ? (string) $validated['lng'] : '',
                'loc' => $validated['loc'] ?? 'map',
            ],
        ]);
    }

    public function show(Worker $worker): View
    {
        abort_unless($worker->status === 'active', 404);

        $worker->load(['user', 'workerType', 'districts', 'portfolios'])
            ->loadCount('reviews')
            ->loadCount(['orders as completed_orders_count' => fn (Builder $query) => $query->where('status', OrderStatus::Completed->value)])
            ->loadAvg('reviews', 'rating');

        return view('workers.show', [
            'worker' => $worker,
            'reviews' => $worker->reviews()
                ->with(['customer:id,name', 'order:id,title'])
                ->latest()
                ->limit(10)
                ->get(),
            'workerPoint' => $worker->user->hasLocation()
                ? ['latitude' => $worker->user->latitude, 'longitude' => $worker->user->longitude]
                : null,
            'serviceAreas' => $worker->districts
                ->map(fn (District $district): array => [
                    'name' => $district->name,
                    'latitude' => (float) $district->latitude,
                    'longitude' => (float) $district->longitude,
                    'radius_km' => $district->pivot->service_radius_km,
                ])
                ->values()
                ->all(),
        ]);
    }

    /**
     * The job location distances are measured from: a point sent as `lat`/`lng` (picked on
     * the map, which may be someone else's address, or the device location; `loc` says which),
     * otherwise the map point saved on the signed-in user's profile.
     *
     * @param  array<string, mixed>  $validated
     * @return array{latitude: float, longitude: float, source: 'map'|'device'|'profile'}|null
     */
    private function resolveOrigin(Request $request, array $validated): ?array
    {
        if ($request->filled('lat') && $request->filled('lng')) {
            return [
                'latitude' => (float) $validated['lat'],
                'longitude' => (float) $validated['lng'],
                'source' => ($validated['loc'] ?? 'map') === 'device' ? 'device' : 'map',
            ];
        }

        $user = $request->user();

        if ($user?->hasLocation()) {
            return [
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
                'source' => 'profile',
            ];
        }

        return null;
    }

    /**
     * Public data for one worker's map pin: only what the popup shows, never contact details.
     *
     * Workers without their own map point are pinned near the centre of their first service
     * district and marked as approximate. Workers with neither are left off the map.
     *
     * @param  array{latitude: float, longitude: float, source: string}|null  $origin
     * @return array{id: int, name: string, type: string, url: string, verified: bool, districts: string, latitude: float, longitude: float, approximate: bool, distance: string|null}|null
     */
    private function mapMarker(Worker $worker, ?array $origin): ?array
    {
        $user = $worker->user;
        $firstDistrict = $worker->districts->first();

        if ($user->hasLocation()) {
            [$latitude, $longitude, $approximate] = [$user->latitude, $user->longitude, false];
        } elseif ($firstDistrict !== null) {
            $angle = deg2rad(fmod($worker->id * 137.508, 360));
            $latitude = (float) $firstDistrict->latitude + self::APPROXIMATE_PIN_SPREAD * sin($angle);
            $longitude = (float) $firstDistrict->longitude + self::APPROXIMATE_PIN_SPREAD * cos($angle);
            $approximate = true;
        } else {
            return null;
        }

        $distanceKm = $origin === null ? null : $worker->distanceFrom($origin['latitude'], $origin['longitude']);

        return [
            'id' => $worker->id,
            'name' => $user->name,
            'type' => $worker->workerType->name,
            'url' => route('workers.show', $worker),
            'verified' => $worker->verified_at !== null,
            'districts' => $worker->districts->pluck('name')->join(', '),
            'latitude' => round($latitude, 7),
            'longitude' => round($longitude, 7),
            'approximate' => $approximate,
            'distance' => $distanceKm === null ? null : ($approximate ? '± ' : '').Haversine::format($distanceKm),
        ];
    }
}
