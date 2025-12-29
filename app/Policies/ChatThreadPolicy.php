<?php

namespace App\Policies;

use App\Models\ChatThread;
use App\Models\User;

class ChatThreadPolicy
{
    /**
     * Determine whether the user can view the chat thread.
     */
    public function view(User $user, ChatThread $chatThread): bool
    {
        return $user->id === $chatThread->client_id ||
            $user->id === $chatThread->freelancer_id;
    }
}
