<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\Milestone;
use App\Models\User;

class MilestonePolicy
{
    /**
     * Determine whether the user can view the milestone.
     */
    public function view(User $user, Milestone $milestone): bool
    {
        return $user->id === $milestone->contract->client_id ||
            $user->id === $milestone->contract->freelancer_id;
    }

    /**
     * Determine whether the user can create milestones.
     */
    public function create(User $user, Contract $contract): bool
    {
        return $user->id === $contract->client_id;
    }

    /**
     * Determine whether the user can update the milestone.
     */
    public function update(User $user, Milestone $milestone): bool
    {
        // Both can update but specific fields/actions are handled in controller
        return $user->id === $milestone->contract->client_id ||
            $user->id === $milestone->contract->freelancer_id;
    }
}
