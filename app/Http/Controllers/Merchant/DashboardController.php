<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'merchant', 403);

        $merchantId = $request->user()->id;
        $ownsProduct = fn ($q) => $q->where('user_id', $merchantId);

        $activeProducts = Product::query()
            ->where('user_id', $merchantId)
            ->where('status', 'active')
            ->count();

        $pendingOrders = Order::query()
            ->where('status', 'pending')
            ->whereHas('items.product', $ownsProduct)
            ->count();

        $completedOrders = Order::query()
            ->where('status', 'completed')
            ->whereHas('items.product', $ownsProduct)
            ->count();

        // Impact: unit dari pesanan completed, hanya produk milik merchant ini.
        $unitsSaved = (int) OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('status', 'completed'))
            ->whereHas('product', $ownsProduct)
            ->sum('quantity');

        $recentOrders = Order::query()
            ->whereHas('items.product', $ownsProduct)
            ->with(['customer', 'items.product'])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('merchant.dashboard', compact(
            'activeProducts', 'pendingOrders', 'completedOrders', 'unitsSaved', 'recentOrders'
        ));
    }
}