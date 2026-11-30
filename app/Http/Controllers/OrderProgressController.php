<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * The worker moves an agreed order forward: start the work, then mark it completed.
 */
class OrderProgressController extends Controller
{
    public function start(Order $order): RedirectResponse
    {
        Gate::authorize('startWork', $order);

        $order->update(['status' => OrderStatus::Processing]);

        return redirect()->route('orders.show', $order)->with('success', 'Pekerjaan dimulai.');
    }

    /**
     * Completed only when nothing is left to pay. The remaining amount is re-checked inside the
     * transaction with the order row locked, so a payment confirmed meanwhile cannot slip past.
     */
    public function complete(Order $order): RedirectResponse
    {
        Gate::authorize('complete', $order);

        DB::transaction(function () use ($order) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $locked->load('payments');

            if ($locked->remainingAmount() !== 0) {
                throw ValidationException::withMessages([
                    'complete' => 'Pesanan belum bisa diselesaikan: masih ada sisa pembayaran '.rupiah($locked->remainingAmount()).'.',
                ]);
            }

            $locked->update(['status' => OrderStatus::Completed]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan selesai. Pelanggan sekarang bisa memberi ulasan.');
    }
}
