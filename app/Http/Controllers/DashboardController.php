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
        $unconfirmedPayments = Payment::query()->whereNull('confirmed_at');

        return view('dashboard.admin', [
            'totalUsers' => (int) $userCountsByRole->sum(),
            'totalTukang' => (int) $userCountsByRole->get('tukang', 0),
            'totalPelanggan' => (int) $userCountsByRole->get('pelanggan', 0),
            'totalWorkerTypes' => WorkerType::query()->count(),
            'activeWorkers' => Worker::query()->active()->count(),
            'verifiedWorkers' => Worker::query()->active()->verified()->count(),

            'statusCounts' => $statusCounts,
            'totalOrders' => (int) $statusCounts->sum(),
            'activeOrders' => $this->sumStatuses($statusCounts, self::ACTIVE_STATUSES),
            'completedOrders' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'confirmedRevenue' => (int) Payment::query()->whereNotNull('confirmed_at')->sum('amount'),
            'agreedValue' => (int) Order::query()->whereIn('status', [OrderStatus::Agreed, OrderStatus::Processing, OrderStatus::Completed])->sum('agreed_price'),

            'unconfirmedPaymentCount' => (clone $unconfirmedPayments)->count(),
            'unconfirmedPaymentAmount' => (int) (clone $unconfirmedPayments)->sum('amount'),
            'pendingChangeCount' => ChangeRequest::query()->where('status', ChangeRequest::PENDING)->count(),
            'reviewCount' => Review::query()->count(),
            'averageRating' => (float) Review::query()->avg('rating'),

            'latestOrders' => Order::query()
                ->with(['customer:id,name', 'worker.user:id,name'])
                ->latest()
                ->limit(6)
                ->get(),
            'latestUsers' => User::query()
                ->latest()
                ->paginate(5, ['id', 'name', 'email', 'role', 'created_at'], 'users_page')
                ->withQueryString(),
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
        $workerPayments = Payment::query()->whereHas('order', fn (Builder $order) => $order->where('worker_id', $worker->id));

        return view('dashboard.tukang', [
            'worker' => $worker,
            'statusCounts' => $statusCounts,
            'newRequests' => (int) $statusCounts->get(OrderStatus::Pending->value, 0),
            'activeJobs' => $this->sumStatuses($statusCounts, [OrderStatus::Approved, OrderStatus::Agreed, OrderStatus::Processing]),
            'completedJobs' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'earnings' => (int) (clone $workerPayments)->whereNotNull('confirmed_at')->sum('amount'),

            'needOfferCount' => (clone $orders)->whereIn('status', [OrderStatus::Pending, OrderStatus::Approved])->whereDoesntHave('offer')->count(),
            'unconfirmedPaymentCount' => (clone $workerPayments)->whereNull('confirmed_at')->count(),
            'unconfirmedPaymentAmount' => (int) (clone $workerPayments)->whereNull('confirmed_at')->sum('amount'),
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

        return view('dashboard.pelanggan', [
            'statusCounts' => $statusCounts,
            'activeOrders' => $this->sumStatuses($statusCounts, self::ACTIVE_STATUSES),
            'completedOrders' => (int) $statusCounts->get(OrderStatus::Completed->value, 0),
            'totalPaid' => (int) Payment::query()
                ->whereNotNull('confirmed_at')
                ->whereHas('order', fn (Builder $order) => $order->where('customer_id', $customer->id))
                ->sum('amount'),

            'offersToApproveCount' => (clone $orders)
                ->where('status', OrderStatus::Approved)
                ->whereHas('offer', fn (Builder $offer) => $offer->whereNull('approved_at'))
                ->count(),
            'changesToAnswerCount' => ChangeRequest::query()
                ->where('status', ChangeRequest::PENDING)
                ->whereHas('order', fn (Builder $order) => $order->where('customer_id', $customer->id))
                ->count(),
            'reviewsToGiveCount' => (clone $orders)->where('status', OrderStatus::Completed)->whereDoesntHave('review')->count(),

            'myOrders' => (clone $orders)
                ->with(['worker.user:id,name', 'worker.workerType:id,name'])
                ->latest()
                ->paginate(5, ['*'], 'orders_page')
                ->withQueryString(),

            'totalWorkers' => Worker::query()->active()->count(),
            'workerTypes' => WorkerType::query()
                ->orderBy('name')
                ->paginate(6, ['id', 'name', 'description'])
                ->withQueryString(),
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
     * @param  Collection<string, int>  $statusCounts
     * @param  list<OrderStatus>  $statuses
     */
    private function sumStatuses(Collection $statusCounts, array $statuses): int
    {
        return (int) collect($statuses)->sum(fn (OrderStatus $status): int => $statusCounts->get($status->value, 0));
    }
}
