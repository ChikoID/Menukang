<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\ChangeRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Role dashboards. Every number comes from the database with aggregate queries
 * (count/sum/avg), not from loading all rows.
 */
class DashboardController extends Controller
{
    /**
     * Statuses of an order that is still moving (not completed, rejected, or cancelled).
     *
     * @var list<OrderStatus>
     */
    private const ACTIVE_STATUSES = [OrderStatus::Pending, OrderStatus::Approved, OrderStatus::Agreed, OrderStatus::Processing];

    /**
     * Send the user to the dashboard that matches their role.
     */
    public function index(Request $request): RedirectResponse|View
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'tukang' => redirect()->route('tukang.dashboard'),
            'pelanggan' => redirect()->route('pelanggan.dashboard'),
            default => view('dashboard.index'),
        };
    }

    public function admin(): View
    {
        $userCountsByRole = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $statusCounts = $this->statusCounts(Order::query());
        $paymentTotals = $this->paymentTotals(Payment::query());
        $reviewTotals = Review::query()->toBase()->selectRaw('count(*) as total, avg(rating) as average')->first();
        $activeWorkerTotals = Worker::query()->active()->toBase()
            ->selectRaw('count(*) as total, count(verified_at) as verified')
            ->first();

        return view('dashboard.admin', [
            'totalUsers' => (int) $userCountsByRole->sum(),
            'totalTukang' => (int) $userCountsByRole->get('tukang', 0),
            'totalPelanggan' => (int) $userCountsByRole->get('pelanggan', 0),
            'totalWorkerTypes' => WorkerType::query()->count(),
            'activeWorkers' => (int) $activeWorkerTotals->total,
            'verifiedWorkers' => (int) $activeWorkerTotals->verified,

            'statusCounts' => $statusCounts,
            'totalOrders' => (int) $statusCounts->sum(),
            'activeOrders' => $this->sumStatuses($statusCounts, self::ACTIVE_STATUSES),
            'completedOrders' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'confirmedRevenue' => $paymentTotals['confirmedAmount'],
            'agreedValue' => (int) Order::query()->whereIn('status', [OrderStatus::Agreed, OrderStatus::Processing, OrderStatus::Completed])->sum('agreed_price'),

            'unconfirmedPaymentCount' => $paymentTotals['unconfirmedCount'],
            'unconfirmedPaymentAmount' => $paymentTotals['unconfirmedAmount'],
            'pendingChangeCount' => ChangeRequest::query()->where('status', ChangeRequest::PENDING)->count(),
            'reviewCount' => (int) $reviewTotals->total,
            'averageRating' => (float) $reviewTotals->average,

            'latestOrders' => Order::query()
                ->with(['customer:id,name', 'worker.user:id,name'])
                ->latest()
                ->limit(4)
                ->get(),
            'latestUsers' => User::query()
                ->latest()
                ->orderByDesc('id')
                ->limit(3)
                ->get(['id', 'name', 'email', 'role', 'created_at']),
        ]);
    }

    public function tukang(Request $request): View
    {
        $worker = Worker::query()
            ->with(['workerType:id,name', 'districts'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('user_id', $request->user()->id)
            ->first();

        if ($worker === null) {
            return view('dashboard.tukang', ['worker' => null]);
        }

        $orders = Order::query()->where('worker_id', $worker->id);
        $statusCounts = $this->statusCounts(clone $orders);
        $paymentTotals = $this->paymentTotals(
            Payment::query()->whereHas('order', fn (Builder $order) => $order->where('worker_id', $worker->id)),
        );

        return view('dashboard.tukang', [
            'worker' => $worker,
            'statusCounts' => $statusCounts,
            'newRequests' => (int) $statusCounts->get(OrderStatus::Pending->value, 0),
            'activeJobs' => $this->sumStatuses($statusCounts, [OrderStatus::Approved, OrderStatus::Agreed, OrderStatus::Processing]),
            'completedJobs' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'earnings' => $paymentTotals['confirmedAmount'],

            'needOfferCount' => (clone $orders)->whereIn('status', [OrderStatus::Pending, OrderStatus::Approved])->whereDoesntHave('offer')->count(),
            'unconfirmedPaymentCount' => $paymentTotals['unconfirmedCount'],
            'unconfirmedPaymentAmount' => $paymentTotals['unconfirmedAmount'],
            'readyToStartCount' => (int) $statusCounts->get(OrderStatus::Agreed->value, 0),

            'recentOrders' => (clone $orders)
                ->with(['customer:id,name', 'district:id,name'])
                ->latest()
                ->paginate(5, ['*'], 'orders_page')
                ->withQueryString(),
        ]);
    }

    public function pelanggan(Request $request): View
    {
        $customer = $request->user();
        $orders = Order::query()->where('customer_id', $customer->id);
        $statusCounts = $this->statusCounts(clone $orders);
        $offersToApprove = (clone $orders)
            ->where('status', OrderStatus::Approved)
            ->whereHas('offer', fn (Builder $offer) => $offer->whereNull('approved_at'));
        $nextActionOrder = (clone $offersToApprove)
            ->with(['worker.workerType:id,name'])
            ->latest()
            ->orderByDesc('id')
            ->first();
        $nextActionType = $nextActionOrder === null ? null : 'offer';

        if ($nextActionOrder === null) {
            $nextActionOrder = (clone $orders)
                ->whereHas('changeRequests', fn (Builder $changeRequest) => $changeRequest->where('status', ChangeRequest::PENDING))
                ->with(['worker.workerType:id,name'])
                ->latest()
                ->orderByDesc('id')
                ->first();
            $nextActionType = $nextActionOrder === null ? null : 'change';
        }

        if ($nextActionOrder === null) {
            $nextActionOrder = (clone $orders)
                ->where('status', OrderStatus::Completed)
                ->whereDoesntHave('review')
                ->with(['worker.workerType:id,name'])
                ->latest()
                ->orderByDesc('id')
                ->first();
            $nextActionType = $nextActionOrder === null ? null : 'review';
        }

        return view('dashboard.pelanggan', [
            'statusCounts' => $statusCounts,
            'waitingResponseCount' => (int) $statusCounts->get(OrderStatus::Pending->value, 0),
            'needsAgreementCount' => (clone $offersToApprove)->count(),
            'activeOrders' => $this->sumStatuses($statusCounts, [OrderStatus::Agreed, OrderStatus::Processing]),
            'completedOrders' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'nextActionOrder' => $nextActionOrder,
            'nextActionType' => $nextActionType,
            'recentOrders' => (clone $orders)
                ->with(['worker.user:id,name', 'worker.workerType:id,name', 'district:id,name', 'offer.items'])
                ->latest()
                ->orderByDesc('id')
                ->limit(2)
                ->get(),
        ]);
    }

    /**
     * Number of orders per status value ('pending' => 3, ...), for the given query.
     *
     * @param  Builder<Order>  $orders
     * @return Collection<string, int>
     */
    private function statusCounts(Builder $orders): Collection
    {
        return $orders
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total): int => (int) $total);
    }

    /**
     * Confirmed and unconfirmed payment totals for the given query, in a single aggregate query.
     *
     * @param  Builder<Payment>  $payments
     * @return array{confirmedAmount: int, unconfirmedCount: int, unconfirmedAmount: int}
     */
    private function paymentTotals(Builder $payments): array
    {
        $totals = $payments->toBase()
            ->selectRaw('coalesce(sum(case when confirmed_at is not null then amount else 0 end), 0) as confirmed_amount')
            ->selectRaw('count(*) - count(confirmed_at) as unconfirmed_count')
            ->selectRaw('coalesce(sum(case when confirmed_at is null then amount else 0 end), 0) as unconfirmed_amount')
            ->first();

        return [
            'confirmedAmount' => (int) $totals->confirmed_amount,
            'unconfirmedCount' => (int) $totals->unconfirmed_count,
            'unconfirmedAmount' => (int) $totals->unconfirmed_amount,
        ];
    }

    /**
     * @param  Collection<string, int>  $statusCounts
     * @param  list<OrderStatus>  $statuses
     */
    private function sumStatuses(Collection $statusCounts, array $statuses): int
    {
        return (int) collect($statuses)->sum(fn (OrderStatus $status): int => $statusCounts->get($status->value, 0));
    }
}
