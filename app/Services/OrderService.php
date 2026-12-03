<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function place(User $customer, int $productId, int $quantity): Order
    {
        return DB::transaction(function () use ($customer, $productId, $quantity) {
            // Kunci baris produk: pembeli lain menunggu sampai transaksi ini selesai.
            $product = Product::query()->whereKey($productId)->lockForUpdate()->first();

            if (! $product || $product->status !== 'active') {
                throw ValidationException::withMessages(['product_id' => 'Produk tidak tersedia.']);
            }

            if (Carbon::parse($product->pickup_deadline)->isPast()) {
                throw ValidationException::withMessages(['product_id' => 'Batas pengambilan produk sudah lewat.']);
            }

            if ($product->stock < 1) {
                throw ValidationException::withMessages(['quantity' => 'Stok habis.']);
            }

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah melebihi stok. Stok tersedia: '.$product->stock.'.',
                ]);
            }

            $product->decrement('stock', $quantity);

            // Harga dan total dihitung server dari database, bukan dari browser.
            $order = new Order();
            $order->forceFill([
                'user_id' => $customer->id,
                'total_price' => round($product->surplus_price * $quantity, 2),
                'status' => 'pending',
            ])->save();

            $item = new OrderItem();
            $item->forceFill([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->surplus_price, // snapshot harga
            ])->save();

            return $order;
        });
    }
}