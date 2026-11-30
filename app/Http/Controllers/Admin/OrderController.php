<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin overview of every order. Details open in the shared order page (orders.show),
 * which OrderPolicy already allows admins to view.
 */
class OrderController extends Controller
{
    /**
     * List orders, optionally filtered by `status` and `search` (job title, customer, or worker name).
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = isset($validated['status']) ? OrderStatus::from($validated['status']) : null;

        $orders = Order::query()
            ->with(['customer:id,name', 'worker.user:id,name', 'worker.workerType:id,name'])
            ->withSum(['payments as paid_amount' => fn (Builder $payments) => $payments->whereNotNull('confirmed_at')], 'amount')
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhereHas('customer', fn (Builder $customer) => $customer->where('name', 'like', "%{$search}%"))
                ->orWhereHas('worker.user', fn (Builder $worker) => $worker->where('name', 'like', "%{$search}%"))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusCounts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'status' => $status,
            'search' => $search,
        ]);
    }
}
