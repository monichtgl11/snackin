<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->isParticipant($user);
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation) && $conversation->status === 'open';
    }

    public function close(User $user, Conversation $conversation): bool
    {
        return $user->isAdmin()
            || ($user->isSeller() && $conversation->seller_id === $user->id);
    }
}
