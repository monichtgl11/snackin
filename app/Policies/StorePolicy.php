<?php

namespace App\Policies;

use App\Models\Store;
use App\Models\User;

class StorePolicy
{
    public function viewReports(User $user, Store $store): bool
    {
        return $user->isSeller() && $store->user_id === $user->id;
    }
}
