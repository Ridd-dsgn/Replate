<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->role === 'customer') {
            return $order->user_id === $user->id;
        }

        return $this->ownsOrderProduct($user, $order);
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->role === 'merchant' && $this->ownsOrderProduct($user, $order);
    }

    private function ownsOrderProduct(User $user, Order $order): bool
    {
        return $user->role === 'merchant'
            && $order->items()
                ->whereHas('product', fn ($q) => $q->where('user_id', $user->id))
                ->exists();
    }
}