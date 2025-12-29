<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Proposal;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    /**
     * Display proposals for a specific job
     */
    public function index(Job $job)
    {
        $this->authorize('view', $job);

        $proposals = $job->proposals()
            ->with('freelancer.freelancerProfile.skills')
            ->latest()
            ->get();

        return view('client.jobs.proposals', compact('job', 'proposals'));
    }

    /**
     * Shortlist a proposal
     */
    public function shortlist(Proposal $proposal)
    {
        $this->authorize('shortlist', $proposal);

        $proposal->shortlist();

        // Auto-transition job to IN_DISCUSSION if it's the first shortlist
        // and current state is OPEN
        if ($proposal->job->isOpen()) {
            $proposal->job->moveToInDiscussion();
        }

        return back()->with('success', 'Proposal shortlisted! Job is now in discussion phase.');
    }

    /**
     * Reject a proposal
     */
    public function reject(Proposal $proposal)
    {
        $this->authorize('reject', $proposal);

        $proposal->reject();

        return back()->with('success', 'Proposal rejected.');
    }
}
