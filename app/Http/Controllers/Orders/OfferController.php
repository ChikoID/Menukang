<?php

namespace App\Http\Controllers\Orders;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveOfferRequest;
use App\Models\Offer;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * The assigned worker writes or revises the itemised offer for an order,
 * until the customer approves it (after that the agreement is locked).
 */
class OfferController extends Controller
{
    public function edit(Order $order): View
    {
        Gate::authorize('makeOffer', $order);

        $order->load(['customer', 'offer.items', 'priceReference', 'worker.workerType']);

        return view('orders.offer', [
            'order' => $order,
            'offer' => $order->offer,
        ]);
    }

    /**
     * Save the offer and replace its rows. Sending an offer means the worker took the request,
     * so a pending order moves to approved.
     */
    public function update(SaveOfferRequest $request, Order $order): RedirectResponse
    {
        $order = $request->order();

        DB::transaction(function () use ($request, $order) {
            /** @var Offer $offer */
            $offer = $order->offer()->updateOrCreate([], $request->safe()->only(['material_by', 'estimated_days', 'notes']) + [
                'down_payment' => $request->integer('down_payment'),
            ]);

            $offer->items()->delete();

            foreach (array_values($request->validated('items')) as $position => $item) {
                $offer->items()->create([
                    'description' => $item['description'],
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (int) $item['unit_price'],
                    'position' => $position,
                ]);
            }

            if ($order->status === OrderStatus::Pending) {
                $order->update(['status' => OrderStatus::Approved]);
            }
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Penawaran tersimpan dan bisa dilihat pelanggan.');
    }
}
