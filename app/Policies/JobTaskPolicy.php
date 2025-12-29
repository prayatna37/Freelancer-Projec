<?php

namespace App\Policies;

use App\Models\JobTask;
use App\Models\User;

class JobTaskPolicy
{
    /**
     * Determine if the user can view any jobs
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the job
     */
    public function view(User $user, JobTask $job): bool
    {
        // Owner can always view
        if ($user->id === $job->client_id) {
            return true;
        }

        // Public can view OPEN jobs
        return $job->isOpen();
    }

    /**
     * Determine if the user can create jobs
     */
    public function create(User $user): bool
    {
        return $user->role === 'client';
    }

    /**
     * Determine if the user can update the job
     */
    public function update(User $user, JobTask $job): bool
    {
        // Only owner and only if DRAFT
        return $user->id === $job->client_id && $job->isDraft();
    }

    /**
     * Determine if the user can delete the job
     */
    public function delete(User $user, JobTask $job): bool
    {
        // Only owner and only if DRAFT
        return $user->id === $job->client_id && $job->isDraft();
    }

    /**
     * Determine if the user can submit job for review
     */
    public function submitForReview(User $user, JobTask $job): bool
    {
        return $user->id === $job->client_id && $job->canSubmitForReview();
    }

    /**
     * Determine if the user can approve the job
     */
    public function approve(User $user, JobTask $job): bool
    {
        return $user->role === 'admin' && $job->canApprove();
    }

    /**
     * Determine if the user can reject the job
     */
    public function reject(User $user, JobTask $job): bool
    {
        return $user->role === 'admin' && $job->canReject();
    }
}
