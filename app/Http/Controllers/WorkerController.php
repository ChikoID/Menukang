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
            'tab' => ['nullable', Rule::in(['list', 'map'])],
        ]);

        $workers = Worker::query()
            ->active()
            ->when($request->filled('type'), fn (Builder $query) => $query->ofType((int) $validated['type']))
            ->when($request->filled('district'), fn (Builder $query) => $query->servesDistrict((int) $validated['district']))
            ->when($request->filled('min_experience'), fn (Builder $query) => $query->minExperience((int) $validated['min_experience']))
            ->when($request->boolean('verified'), fn (Builder $query) => $query->verified())
            ->with(['user', 'workerType', 'districts'])
            ->orderByDesc('verified_at')
            ->orderByDesc('experience_years')
            ->paginate(12)
            ->withQueryString();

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
            'tab' => $validated['tab'] ?? 'list',
            'filters' => [
                'type' => $validated['type'] ?? '',
                'district' => $validated['district'] ?? '',
                'min_experience' => $validated['min_experience'] ?? '',
                'verified' => $request->boolean('verified'),
            ],
        ]);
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
