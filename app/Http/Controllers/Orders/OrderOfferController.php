<?php

namespace App\Http\Controllers\Orders;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcceptOfferRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OrderOfferController extends Controller
{
    /**
     * The customer approves the offer. In one transaction: tick the technical notes, stamp the
     * offer as approved (which locks it and its items), and copy the agreement onto the order.
     */
    public function accept(AcceptOfferRequest $request, Order $order): RedirectResponse
    {
        $order = $request->order();
        $offer = $order->offer;
        $ticked = array_map('intval', (array) $request->validated('acknowledged', []));

        DB::transaction(function () use ($order, $offer, $ticked) {
            $order->survey?->technicalNotes()
                ->whereKey($ticked)
                ->whereNull('acknowledged_at')
                ->update(['acknowledged_at' => now()]);

            $offer->update(['approved_at' => now()]);

            $order->update([
                'agreed_price' => $offer->total(),
                'down_payment' => $offer->down_payment,
                'material_by' => $offer->material_by,
                'status' => OrderStatus::Agreed,
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Penawaran disetujui. Kesepakatan sudah tercatat dan tidak bisa diubah lagi.');
    }
}
