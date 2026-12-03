<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isCustomer(), 403);

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('items.product')
            ->latest('id')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->user()->isCustomer(), 403);
        Gate::authorize('view', $order);

        $order->load('items.product.merchant');

        return view('customer.orders.show', compact('order'));
    }

    public function store(StoreOrderRequest $request, OrderService $orders): RedirectResponse
    {
        $order = $orders->place(
            $request->user(),
            (int) $request->validated('product_id'),
            (int) $request->validated('quantity')
        );

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Datang ke lokasi merchant dan bayar saat pickup.');
    }
}