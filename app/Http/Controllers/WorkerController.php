<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Worker;
use App\Models\WorkerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkerController extends Controller
{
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
            'tab' => ['nullable', Rule::in(['list', 'map'])],
        ]);

        $origin = $this->resolveOrigin($request, $validated);
        $filterByReach = $request->boolean('reach') && $origin !== null;

        $workers = Worker::query()
            ->active()
            ->when($request->filled('type'), fn (Builder $query) => $query->ofType((int) $validated['type']))
            ->when($request->filled('district'), fn (Builder $query) => $query->servesDistrict((int) $validated['district']))
            ->when($request->filled('min_experience'), fn (Builder $query) => $query->minExperience((int) $validated['min_experience']))
            ->when($request->boolean('verified'), fn (Builder $query) => $query->verified())
            ->when($filterByReach, fn (Builder $query) => $query->reachesLocation($origin['latitude'], $origin['longitude']))
            ->with(['user', 'workerType', 'districts'])
            ->orderByDesc('verified_at')
            ->orderByDesc('experience_years')
            ->paginate(12)
            ->withQueryString();

        /** @var array<int, float|null> $distances Kilometres from the origin, keyed by worker id. */
        $distances = $origin === null ? [] : $workers->getCollection()
            ->mapWithKeys(fn (Worker $worker): array => [
                $worker->id => $worker->distanceFrom($origin['latitude'], $origin['longitude']),
            ])
            ->all();

        $mapLocations = [];

        foreach ($workers as $worker) {
            foreach ($worker->districts as $district) {
                $mapLocations[$district->id] ??= [
                    'name' => $district->name,
                    'latitude' => (float) $district->latitude,
                    'longitude' => (float) $district->longitude,
                    'workers' => [],
                ];

                $mapLocations[$district->id]['workers'][] = [
                    'name' => $worker->user->name,
                    'type' => $worker->workerType->name,
                    'radius_km' => $district->pivot->service_radius_km,
                ];
            }
        }

        return view('workers.index', [
            'workers' => $workers,
            'workerTypes' => WorkerType::query()->orderBy('name')->get(['id', 'name']),
            'districts' => District::query()->orderBy('name')->get(['id', 'name']),
            'mapLocations' => array_values($mapLocations),
            'origin' => $origin,
            'distances' => $distances,
            'reachIgnored' => $request->boolean('reach') && $origin === null,
            'tab' => $validated['tab'] ?? 'list',
            'filters' => [
                'type' => $validated['type'] ?? '',
                'district' => $validated['district'] ?? '',
                'min_experience' => $validated['min_experience'] ?? '',
                'verified' => $request->boolean('verified'),
                'reach' => $request->boolean('reach'),
                'lat' => $request->filled('lat') ? (string) $validated['lat'] : '',
                'lng' => $request->filled('lng') ? (string) $validated['lng'] : '',
            ],
        ]);
    }

    /**
     * The point distances are measured from: the device location sent as `lat`/`lng`,
     * otherwise the map point saved on the signed-in user's profile.
     *
     * @param  array<string, mixed>  $validated
     * @return array{latitude: float, longitude: float, source: 'device'|'profile'}|null
     */
    private function resolveOrigin(Request $request, array $validated): ?array
    {
        if ($request->filled('lat') && $request->filled('lng')) {
            return [
                'latitude' => (float) $validated['lat'],
                'longitude' => (float) $validated['lng'],
                'source' => 'device',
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

    public function show(Worker $worker): View
    {
        abort_unless($worker->status === 'active', 404);

        $worker->load(['user', 'workerType', 'districts', 'portfolios']);

        return view('workers.show', [
            'worker' => $worker,
        ]);
    }
}
