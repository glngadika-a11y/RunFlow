<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function view(User $user, Event $event): bool
    {
        if ($user->role === 'EO') {
            return true;
        }
        return $user->role === 'Client' && $event->id_client === $user->id;
    }

    public function update(User $user, Event $event): bool
    {
        return $user->role === 'EO';
    }
}
