<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Milestone;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    /**
     * Store a newly created milestone.
     */
    public function store(Request $request, Contract $contract)
    {
        $this->authorize('update', $contract); // Only client can add milestones

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
        ]);

        $contract->milestones()->create([
            'title' => $request->title,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Milestone added.');
    }

    /**
     * Update the specified milestone (Status changes).
     */
    /**
     * Update the specified milestone (Status changes).
     */
    public function update(Request $request, Milestone $milestone, \App\Services\WalletService $walletService)
    {
        $this->authorize('view', $milestone->contract);

        $action = $request->input('action');
        $user = auth()->user();

        // simple state machine
        if ($milestone->status === 'active' && $action === 'submit' && $user->id === $milestone->contract->freelancer_id) {
            // Deprecated: Logic moved to MilestoneSubmissionController
            // Keeping purely for simple status toggle if needed, but UI should force attachment flow
            $milestone->update(['status' => 'submitted']);

        } elseif ($milestone->status === 'submitted' && $action === 'approve' && $user->id === $milestone->contract->client_id) {

            // 1. Release Escrow & Pay Freelancer
            $walletService->releaseEscrow($milestone);

            // 2. Update Status
            $milestone->update(['status' => $newStatus ?? 'approved']); // Use $newStatus if available, otherwise default to 'approved'

            // Notify Freelancer
            $milestone->contract->freelancer->notify(new MilestoneStatusUpdated($milestone, $newStatus ?? 'approved'));

            // Activate next pending milestone
            $nextMilestone = $milestone->contract->milestones()->where('status', 'pending')->first();
            if ($nextMilestone) {
                $nextMilestone->update(['status' => 'active']);
            } else {
                // No more milestones? Complete the contract and job
                $hasPending = $milestone->contract->milestones()->whereIn('status', ['pending', 'active', 'revision_requested'])->exists();
                if (!$hasPending) {
                    $contract = $milestone->contract;
                    $contract->update([
                        'status' => 'completed',
                        'completed_at' => now()
                    ]);

                    // Close the job
                    $contract->job->update(['state' => 'closed']);
                }
            }

        } elseif ($milestone->status === 'submitted' && $action === 'reject' && $user->id === $milestone->contract->client_id) {
            $milestone->update(['status' => 'revision_requested']);
        } elseif ($milestone->status === 'revision_requested' && $action === 'submit' && $user->id === $milestone->contract->freelancer_id) {
            // Deprecated
            $milestone->update(['status' => 'submitted']);
        }

        return back()->with('success', 'Milestone updated.');
    }

    // Activate a pending milestone manually
    public function activate(Milestone $milestone)
    {
        $this->authorize('update', $milestone->contract);

        if ($milestone->status === 'pending') {
            $milestone->update(['status' => 'active']);
        }

        return back()->with('success', 'Milestone activated.');
    }
}
