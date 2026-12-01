<?php

namespace App\Policies;

use App\Models\User;

class ReviewPolicy
{
    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}
