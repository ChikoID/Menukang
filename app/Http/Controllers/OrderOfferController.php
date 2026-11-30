<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\AcceptOfferRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OrderOfferController extends Controller
{
    /**
     * Record the customer's acknowledgement of every technical note, then accept the offer:
     * the survey's price, down payment, and material arrangement become the order's agreement.
     */
    public function accept(AcceptOfferRequest $request, Order $order): RedirectResponse
    {
        $survey = $request->order()->survey;
        $ticked = array_map('intval', (array) $request->validated('acknowledged', []));

        DB::transaction(function () use ($order, $survey, $ticked): void {
            $survey->technicalNotes()
                ->whereKey($ticked)
                ->whereNull('acknowledged_at')
                ->update(['acknowledged_at' => now()]);

            $order->update([
                'agreed_price' => $survey->quoted_price,
                'down_payment' => $survey->quoted_down_payment,
                'material_by' => $survey->material_by,
                'status' => OrderStatus::Agreed,
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Penawaran diterima. Kesepakatan biaya sudah tercatat di pesanan ini.');
    }
}
