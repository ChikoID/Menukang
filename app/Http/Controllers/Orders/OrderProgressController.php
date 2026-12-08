<?php

namespace App\Http\Controllers\Orders;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProgressLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * The worker moves an agreed order forward: start the work, then mark it completed.
 */
class OrderProgressController extends Controller
{
    public function start(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('startWork', $order);

        DB::transaction(function () use ($request, $order) {
            $order->update(['status' => OrderStatus::Processing]);
            ProgressLog::recordSystem($order, 'Pekerjaan dimulai', null, $request->user());
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pekerjaan dimulai.');
    }

    /**
     * Completed only when nothing is left to pay. The remaining amount is re-checked inside the
     * transaction with the order row locked, so a payment confirmed meanwhile cannot slip past.
     */
    public function complete(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('complete', $order);

        DB::transaction(function () use ($request, $order) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $locked->load(['payments', 'changeRequests']);

            if ($locked->remainingAmount() !== 0) {
                throw ValidationException::withMessages([
                    'complete' => 'Pesanan belum bisa diselesaikan: masih ada sisa pembayaran '.rupiah($locked->remainingAmount()).'.',
                ]);
            }

            if ($locked->changeRequests->contains->isPending()) {
                throw ValidationException::withMessages([
                    'complete' => 'Pesanan belum bisa diselesaikan: masih ada permintaan perubahan yang menunggu tanggapan pelanggan.',
                ]);
            }

            $locked->update(['status' => OrderStatus::Completed]);
            ProgressLog::recordSystem($locked, 'Pesanan selesai', 'Total '.rupiah((int) $locked->agreed_price).' lunas.', $request->user());
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan selesai. Pelanggan sekarang bisa memberi ulasan.');
    }
}
