<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('customer_id', $request->user()->id)
            ->with(['worker.user:id,name', 'worker.workerType:id,name', 'district:id,name', 'offer.items'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('orders.customer-index', ['orders' => $orders]);
    }
}
