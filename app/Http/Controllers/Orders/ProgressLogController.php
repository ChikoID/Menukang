<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgressLogRequest;
use App\Models\Order;
use App\Models\ProgressLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProgressLogController extends Controller
{
    /**
     * The worker posts a progress update (optionally with a photo) on the order's timeline.
     */
    public function store(StoreProgressLogRequest $request, Order $order): RedirectResponse
    {
        $photoPath = null;

        if ($request->hasFile('progress_photo')) {
            $photoPath = $request->file('progress_photo')->store("progress/{$order->id}", 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Foto perkembangan gagal disimpan.');
            }
        }

        try {
            $order->progressLogs()->create([
                'user_id' => $request->user()->id,
                'kind' => ProgressLog::UPDATE,
                'title' => $request->validated('progress_title'),
                'note' => $request->validated('progress_note'),
                'photo_path' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            if ($photoPath !== null) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->to(route('orders.show', $order).'#linimasa')
            ->with('success', 'Perkembangan pekerjaan ditambahkan ke linimasa.');
    }
}
