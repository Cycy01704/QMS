<?php

namespace App\Policies;

use App\Models\Queue;
use App\Models\User;

class QueuePolicy
{
    /**
     * Determine whether the user can manage queues.
     */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can call the queue.
     */
    public function call(User $user, Queue $queue): bool
    {
        // Must be an operator assigned to a window
        if (!$user->isOperator() || !$user->window) {
            return false;
        }

        // Window must support the queue's transaction type
        if (!$user->window->transactions->contains($queue->transaction_id)) {
            return false;
        }

        return true;
    }
}
