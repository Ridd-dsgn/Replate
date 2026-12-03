<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $orders): RedirectResponse
    {
        $productId = (int) $request->validated('product_id');

        $order = $orders->place($request->user(), $productId, (int) $request->validated('quantity'));

        // Halaman detail pesanan dibuat di Langkah 13; sementara kembali ke produk.
        return redirect()
            ->route('products.show', $productId)
            ->with('success', 'Pesanan #'.$order->id.' berhasil dibuat. Datang ke lokasi merchant dan bayar saat pickup.');
    }
}