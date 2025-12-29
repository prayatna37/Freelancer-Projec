<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\MilestoneSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MilestoneSubmissionController extends Controller
{
    /**
     * Store a newly created submission in storage.
     */
    public function store(Request $request, Milestone $milestone)
    {
        // 1. Authorization: Only the assigned freelancer can submit
        if (auth()->id() !== $milestone->contract->freelancer_id) {
            abort(403);
        }

        // 2. Validation: Milestone must be active or in revision
        if (!in_array($milestone->status, ['active', 'revision_requested'])) {
            return back()->with('error', 'You can only submit work for active milestones.');
        }

        $request->validate([
            'notes' => 'nullable|string',
            'attachment' => 'nullable|file|max:20480', // 20MB
        ]);

        DB::transaction(function () use ($request, $milestone) {
            $path = null;
            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('submissions', 'public');
            }

            // Create Submission Record
            $milestone->submissions()->create([
                'submitted_by' => auth()->id(),
                'notes' => $request->notes,
                'attachment_path' => $path,
                'submitted_at' => now(),
            ]);

            // Update Milestone Status
            $milestone->update(['status' => 'submitted']);
        });

        // Notify Client
        $milestone->contract->client->notify(new \App\Notifications\MilestoneStatusUpdated($milestone, 'submitted'));

        return redirect()->route('contracts.show', $milestone->contract)->with('success', 'Work submitted for review.');
    }
}
