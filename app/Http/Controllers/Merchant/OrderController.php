<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'merchant', 403);

        $merchantId = $request->user()->id;

        // Hanya order yang berisi produk milik merchant ini.
        $orders = Order::query()
            ->whereHas('items.product', fn ($q) => $q->where('user_id', $merchantId))
            ->with(['customer', 'items.product'])
            ->latest('id')
            ->paginate(15);

        return view('merchant.orders.index', compact('orders'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order, OrderStatusService $service): RedirectResponse
    {
        Gate::authorize('updateStatus', $order);

        $service->change($order, $request->validated('status'));

        return back()->with('success', 'Status pesanan #'.$order->id.' berhasil diperbarui.');
    }
}