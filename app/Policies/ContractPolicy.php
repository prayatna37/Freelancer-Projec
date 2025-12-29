<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    /**
     * Determine whether the user can view the contract.
     */
    public function view(User $user, Contract $contract): bool
    {
        return $user->id === $contract->client_id ||
            $user->id === $contract->freelancer_id;
    }

    /**
     * Determine whether the user can update the contract (Client only usually).
     */
    public function update(User $user, Contract $contract): bool
    {
        return $user->id === $contract->client_id;
    }
}
