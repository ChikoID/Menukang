<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\District;
use App\Models\Order;
use App\Models\PriceReference;
use App\Models\Worker;
use App\Support\OrderDetailFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    /**
     * Form "Ajukan Pekerjaan" ke satu tukang.
     */
    public function create(Request $request, Worker $worker): View
    {
        Gate::authorize('create', Order::class);
        abort_unless($worker->status === 'active', 404);

        $worker->load(['user', 'workerType', 'districts']);

        return view('orders.create', [
            'worker' => $worker,
            'customer' => $request->user(),
            'detailFields' => OrderDetailFields::for($worker->workerType),
            'examplePhotos' => OrderDetailFields::examplePhotos($worker->workerType),
            'districts' => District::query()->orderBy('name')->get(['id', 'name']),
            'priceReferences' => PriceReference::query()
                ->where('worker_type_id', $worker->worker_type_id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'unit', 'min_price', 'max_price']),
            'serviceBounds' => District::serviceBounds(),
        ]);
    }

    /**
     * Save the request together with its object and surroundings photos.
     * Photos already written to disk are removed again if anything fails.
     */
    public function store(StoreOrderRequest $request, Worker $worker): RedirectResponse
    {
        $worker = $request->worker();
        $storedPaths = [];

        try {
            $order = DB::transaction(function () use ($request, $worker, &$storedPaths): Order {
                $order = $request->user()->orders()->create([
                    ...$request->safe()->only([
                        'title', 'description', 'address', 'district_id', 'latitude', 'longitude',
                        'contact_name', 'contact_phone', 'scheduled_date', 'price_reference_id',
                    ]),
                    'worker_id' => $worker->id,
                    'details' => OrderDetailFields::clean($worker->workerType, $request->validated('details') ?? []),
                    'status' => OrderStatus::Pending,
                ]);

                foreach (['object' => 'photo_object', 'surroundings' => 'photo_surroundings'] as $kind => $input) {
                    $path = $request->file($input)->store("orders/{$order->id}", 'public');

                    if ($path === false) {
                        throw new RuntimeException('Foto pesanan gagal disimpan.');
                    }

                    $storedPaths[] = $path;
                    $order->photos()->create(['path' => $path, 'kind' => $kind]);
                }

                return $order;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pengajuan pekerjaan terkirim. Tunggu respons dari '.$worker->user->name.'.');
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['customer', 'worker.user', 'worker.workerType', 'district', 'priceReference', 'photos', 'review', 'survey.technicalNotes', 'offer.items', 'payments', 'changeRequests', 'progressLogs.user']);

        return view('orders.show', [
            'order' => $order,
            'detailRows' => OrderDetailFields::describe($order->worker->workerType, $order->details),
        ]);
    }
}
