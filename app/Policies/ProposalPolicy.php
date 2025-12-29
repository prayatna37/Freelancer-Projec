<?php

namespace App\Policies;

use App\Models\Proposal;
use App\Models\User;

class ProposalPolicy
{
    /**
     * Determine if the user can view the proposal
     */
    public function view(User $user, Proposal $proposal): bool
    {
        // Freelancer who owns the proposal
        if ($user->id === $proposal->freelancer_id) {
            return true;
        }

        // Client who owns the job
        if ($user->id === $proposal->job->client_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can withdraw the proposal
     */
    public function delete(User $user, Proposal $proposal): bool
    {
        // Only freelancer can withdraw, and only if submitted/shortlisted
        return $user->id === $proposal->freelancer_id
            && in_array($proposal->status, [Proposal::STATUS_SUBMITTED, Proposal::STATUS_SHORTLISTED]);
    }

    /**
     * Determine if the user can shortlist the proposal
     */
    public function shortlist(User $user, Proposal $proposal): bool
    {
        // Only job owner (client)
        return $user->id === $proposal->job->client_id;
    }

    /**
     * Determine if the user can reject the proposal
     */
    public function reject(User $user, Proposal $proposal): bool
    {
        // Only job owner (client)
        return $user->id === $proposal->job->client_id;
    }
}
