<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    /**
     * The customer records a payment with its proof photo; it waits for the worker's confirmation.
     */
    public function store(StorePaymentRequest $request, Order $order): RedirectResponse
    {
        $proofPath = null;

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store("payments/{$order->id}", 'public');

            if ($proofPath === false) {
                throw new RuntimeException('Bukti pembayaran gagal disimpan.');
            }
        }

        try {
            $order->payments()->create([
                'amount' => $request->integer('amount'),
                'method' => $request->validated('method'),
                'proof_path' => $proofPath,
                'note' => $request->validated('note'),
            ]);
        } catch (Throwable $exception) {
            if ($proofPath !== null) {
                Storage::disk('public')->delete($proofPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran '.rupiah($request->integer('amount')).' tercatat. Menunggu konfirmasi tukang.');
    }

    /**
     * The worker confirms the money arrived; only confirmed payments reduce what is left to pay.
     */
    public function confirm(Order $order, Payment $payment): RedirectResponse
    {
        Gate::authorize('confirmPayment', $order);
        abort_unless($payment->order_id === $order->id, 404);

        if (! $payment->isConfirmed()) {
            $payment->update(['confirmed_at' => now()]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran '.rupiah($payment->amount).' dikonfirmasi.');
    }
}
