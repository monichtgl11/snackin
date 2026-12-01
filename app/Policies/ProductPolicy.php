<?php

namespace App\Policies;

use App\Models\User;

class ProductPolicy
{
    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}
