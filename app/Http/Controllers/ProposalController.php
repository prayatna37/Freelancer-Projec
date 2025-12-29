<?php

namespace App\Http\Controllers;

use App\Models\JobTask;
use App\Models\Proposal;
use Illuminate\Http\Request;
use App\Notifications\NewProposalReceived; // Added this just in case, though might need to check if it exists

class ProposalController extends Controller
{
    /**
     * Display a listing of the freelancer's proposals
     */
    public function index()
    {
        $proposals = auth()->user()->proposals()->with('job.client')->latest()->get();
        return view('freelancer.proposals.index', compact('proposals'));
    }

    /**
     * Store a newly created proposal with validation
     */
    public function store(Request $request, JobTask $job)
    {
        // Check if user is freelancer
        if (auth()->user()->role !== 'freelancer') {
            return back()->with('error', 'Only freelancers can submit proposals.');
        }

        // Check validation rules
        if (!Proposal::canSubmit(auth()->user(), $job)) {
            if (!$job->isOpen()) {
                return back()->with('error', 'This job is no longer accepting proposals.');
            }
            if (!auth()->user()->hasCompleteProfile()) {
                return redirect()->route('freelancer.profile.edit')
                    ->with('error', 'Please complete your profile (Bio, Hourly Rate, Skills) before submitting proposals.');
            }
            return back()->with('error', 'You have already submitted a proposal for this job.');
        }

        $validated = $request->validate([
            'cover_letter' => 'required|string|min:50',
            'proposed_price' => 'required|numeric|min:0',
            'proposed_timeline' => 'required|string|max:255',
        ]);

        $proposal = Proposal::create([
            'job_id' => $job->id,
            'freelancer_id' => auth()->id(),
            'cover_letter' => $validated['cover_letter'],
            'proposed_price' => $validated['proposed_price'],
            'proposed_timeline' => $validated['proposed_timeline'],
            'status' => Proposal::STATUS_SUBMITTED,
        ]);

        // Update job state if it's still open
        $job->moveToInDiscussion();

        // Notify Client
        $job->client->notify(new NewProposalReceived($proposal));

        return redirect()->route('freelancer.proposals.index')
            ->with('success', 'Proposal submitted successfully!');
    }

    /**
     * Display the specified proposal
     */
    public function show(Proposal $proposal)
    {
        $this->authorize('view', $proposal);
        $proposal->load('job.client');
        return view('freelancer.proposals.show', compact('proposal'));
    }

    /**
     * Withdraw the specified proposal
     */
    public function destroy(Proposal $proposal)
    {
        $this->authorize('delete', $proposal);

        if ($proposal->withdraw()) {
            return redirect()->route('freelancer.proposals.index')
                ->with('success', 'Proposal withdrawn successfully.');
        }

        return back()->with('error', 'Cannot withdraw this proposal.');
    }
}
