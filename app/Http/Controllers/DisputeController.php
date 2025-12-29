<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Dispute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisputeController extends Controller
{
    /**
     * Show the form for creating a new dispute.
     */
    public function create(Contract $contract)
    {
        // Policy Check: Participant only
        if (auth()->id() !== $contract->client_id && auth()->id() !== $contract->freelancer_id) {
            abort(403);
        }

        return view('disputes.create', compact('contract'));
    }

    /**
     * Store a newly created dispute in storage.
     */
    public function store(Request $request, Contract $contract)
    {
        if (auth()->id() !== $contract->client_id && auth()->id() !== $contract->freelancer_id) {
            abort(403);
        }

        // Must be active
        if ($contract->status === 'completed' || $contract->status === 'cancelled') {
            return back()->with('error', 'Cannot dispute a closed contract.');
        }

        $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        DB::transaction(function () use ($request, $contract) {
            $dispute = Dispute::create([
                'job_id' => $contract->job_id,
                'contract_id' => $contract->id,
                'opened_by' => auth()->id(),
                'against_user_id' => (auth()->id() === $contract->client_id) ? $contract->freelancer_id : $contract->client_id,
                'reason' => $request->reason,
                'description' => $request->description,
                'status' => 'open',
            ]);

            // Attachment
            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('disputes', 'public');
                $dispute->attachments()->create(['path' => $path]);
            }

            // Events
            $dispute->events()->create([
                'actor_id' => auth()->id(),
                'action' => 'opened',
                'notes' => 'Dispute opened by ' . auth()->user()->name,
            ]);

            // Update Job State
            $contract->job->update(['state' => 'disputed']);

            // Notify 'Against' User
            $againstUser = ($contract->client_id === auth()->id()) ? $contract->freelancer : $contract->client;
            $againstUser->notify(new \App\Notifications\DisputeStatusUpdated($dispute, 'opened'));

            // Notify Admin? (Usually separate channel or just dashboard reliance)
        });

        return redirect()->route('dashboard')->with('success', 'Dispute opened. Admin will review shortly.');
    }

    public function show(Dispute $dispute)
    {
        if (auth()->id() !== $dispute->opened_by && auth()->id() !== $dispute->against_user_id) {
            abort(403);
        }
        return view('disputes.show', compact('dispute'));
    }
}
