<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    /** Satu-satunya transisi yang sah. */
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['completed', 'cancelled'],
    ];

    public function change(Order $order, string $newStatus): Order
    {
        return DB::transaction(function () use ($order, $newStatus) {
            // Kunci baris order: klik ganda atau dua tab harus antre satu per satu.
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            // Baca status mentah dari database setelah terkunci.
            $current = (string) $locked->getRawOriginal('status');
            $allowed = self::TRANSITIONS[$current] ?? [];

            if (! in_array($newStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tidak diizinkan. Status saat ini: '.$current.'.',
                ]);
            }

            if ($newStatus === 'cancelled') {
                // Hanya sampai sini jika status sebelumnya pending/confirmed,
                // jadi stok dikembalikan tepat satu kali.
                foreach ($locked->items()->get() as $item) {
                    Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $locked->forceFill(['status' => $newStatus])->save();

            return $locked;
        });
    }
}