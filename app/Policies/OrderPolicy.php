<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function dispute(User $user, Order $order): bool
    {
        if ($user->role !== 'customer' || $order->user_id !== $user->id) {
            return false;
        }

        return in_array($order->status, ['paid', 'processing', 'shipped', 'completed'], true)
            && ! $order->dispute()->exists();
    }
}
