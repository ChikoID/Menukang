<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Save the customer's review of a completed order (one per order).
     */
    public function store(StoreReviewRequest $request, Order $order): RedirectResponse
    {
        $order->review()->create([
            'worker_id' => $order->worker_id,
            'customer_id' => $request->user()->id,
            'rating' => $request->integer('rating'),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Terima kasih, ulasan Anda sudah tersimpan.');
    }
}
