<?php

namespace App\Policies;

use App\Models\Dispute;
use App\Models\User;

class DisputePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Dispute $dispute): bool
    {
        return $user->isAdmin()
            || ($user->role === 'customer' && $dispute->user_id === $user->id);
    }

    public function decide(User $user, Dispute $dispute): bool
    {
        return $user->isAdmin();
    }
}
