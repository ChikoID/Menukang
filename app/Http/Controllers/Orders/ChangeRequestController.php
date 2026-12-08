<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChangeRequestRequest;
use App\Models\ChangeRequest;
use App\Models\Order;
use App\Models\ProgressLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Mid-job changes: the worker proposes extra work and cost with a photo, the customer approves
 * (agreed_price grows by the amount) or rejects. Responded requests can no longer change.
 */
class ChangeRequestController extends Controller
{
    public function store(StoreChangeRequestRequest $request, Order $order): RedirectResponse
    {
        $photoPath = $request->file('photo')->store("change-requests/{$order->id}", 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Foto bukti gagal disimpan.');
        }

        try {
            DB::transaction(function () use ($request, $order, $photoPath) {
                $changeRequest = $order->changeRequests()->create([
                    ...$request->safe()->only(['title', 'reason', 'amount', 'extra_days']),
                    'photo_path' => $photoPath,
                ]);

                ProgressLog::recordSystem(
                    $order,
                    'Tukang mengajukan perubahan: '.$changeRequest->title,
                    'Biaya tambahan '.rupiah($changeRequest->amount).', menunggu persetujuan pelanggan.',
                    $request->user(),
                );
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photoPath);

            throw $exception;
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Permintaan perubahan terkirim ke pelanggan.');
    }

    /**
     * Approve: raise the agreed price by the change amount. Both rows are locked and the status
     * re-checked inside the transaction, so a double submit cannot add the amount twice.
     */
    public function approve(Request $request, Order $order, ChangeRequest $changeRequest): RedirectResponse
    {
        Gate::authorize('respondToChange', $order);
        abort_unless($changeRequest->order_id === $order->id, 404);

        DB::transaction(function () use ($request, $order, $changeRequest) {
            $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $lockedChange = ChangeRequest::query()->whereKey($changeRequest->id)->lockForUpdate()->firstOrFail();

            if (! $lockedChange->isPending()) {
                throw ValidationException::withMessages(['change' => 'Permintaan perubahan ini sudah ditanggapi.']);
            }

            $lockedChange->update(['status' => ChangeRequest::APPROVED, 'responded_at' => now()]);

            $previousTotal = (int) $lockedOrder->agreed_price;
            $lockedOrder->update(['agreed_price' => $previousTotal + $lockedChange->amount]);

            ProgressLog::recordSystem(
                $lockedOrder,
                'Pelanggan menyetujui perubahan: '.$lockedChange->title,
                'Total kesepakatan berubah dari '.rupiah($previousTotal).' menjadi '.rupiah($lockedOrder->agreed_price).'.',
                $request->user(),
            );
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Perubahan disetujui. Total kesepakatan diperbarui.');
    }

    public function reject(Request $request, Order $order, ChangeRequest $changeRequest): RedirectResponse
    {
        Gate::authorize('respondToChange', $order);
        abort_unless($changeRequest->order_id === $order->id, 404);

        DB::transaction(function () use ($request, $order, $changeRequest) {
            $lockedChange = ChangeRequest::query()->whereKey($changeRequest->id)->lockForUpdate()->firstOrFail();

            if (! $lockedChange->isPending()) {
                throw ValidationException::withMessages(['change' => 'Permintaan perubahan ini sudah ditanggapi.']);
            }

            $lockedChange->update(['status' => ChangeRequest::REJECTED, 'responded_at' => now()]);

            ProgressLog::recordSystem($order, 'Pelanggan menolak perubahan: '.$lockedChange->title, null, $request->user());
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Perubahan ditolak. Total kesepakatan tidak berubah.');
    }
}
