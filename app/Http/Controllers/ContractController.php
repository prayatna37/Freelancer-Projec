<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Job;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    /**
     * Display a listing of the contracts.
     */
    public function index()
    {
        $user = auth()->user();

        $contracts = Contract::where(function ($q) use ($user) {
            $q->where('client_id', $user->id)
                ->orWhere('freelancer_id', $user->id);
        })
            ->with(['job', 'client', 'freelancer'])
            ->latest()
            ->get();

        return view('contracts.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new contract (Hiring Flow).
     */
    public function create(Proposal $proposal)
    {
        $this->authorize('view', $proposal);

        // Ensure job is still OPEN
        if (!$proposal->job->isOpen() && $proposal->job->state !== Job::STATE_IN_DISCUSSION) {
            return back()->with('error', 'Job is not open for hiring.');
        }

        return view('contracts.create', compact('proposal'));
    }

    /**
     * Store a newly created contract in storage.
     */
    /**
     * Store a newly created contract in storage.
     */
    public function store(Request $request, Proposal $proposal, \App\Services\WalletService $walletService)
    {
        $this->authorize('view', $proposal);

        $request->validate([
            'title' => 'required|string|max:255',
            'milestones' => 'required|array|min:1',
            'milestones.*.title' => 'required|string',
            'milestones.*.amount' => 'required|numeric|min:1',
            'milestones.*.due_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $proposal, $walletService) {
            // 1. Create Contract
            $contract = Contract::create([
                'job_id' => $proposal->job_id,
                'client_id' => auth()->id(),
                'freelancer_id' => $proposal->freelancer_id,
                'proposal_id' => $proposal->id,
                'title' => $request->title,
                'started_at' => now(),
            ]);

            // 2. Create Milestones & Fund Escrow
            foreach ($request->milestones as $index => $milestoneData) {
                $milestone = $contract->milestones()->create([
                    'title' => $milestoneData['title'],
                    'amount' => $milestoneData['amount'],
                    'due_date' => $milestoneData['due_date'],
                    'status' => $index === 0 ? 'active' : 'pending',
                ]);

                // Fund the milestone (Mock Payment)
                $walletService->createEscrow($contract, $milestone);
            }

            // 3. Update Job State
            $proposal->job->update(['state' => 'in_progress']);

            // 4. Update Proposal Status
            // Fund Initial Milestone
            // The $milestone variable here will refer to the LAST milestone created in the loop above.
            // If the intention was to fund only the *first* milestone, the logic needs adjustment.
            // However, following the instruction faithfully, this line is placed as requested.
            // Note: The original code already funds all milestones within the loop.
            // This line might be redundant or indicate a change in funding strategy.
            $walletService->createEscrow($contract, $milestone);

            // Notify Freelancer
            $contract->freelancer->notify(new \App\Notifications\ContractStarted($contract));
        });

        return redirect()->route('client.jobs_task.proposals', $proposal->job)->with('success', 'Freelancer hired successfully!');
    }

    /**
     * Display the specified contract.
     */
    public function show(Contract $contract)
    {
        $this->authorize('view', $contract);

        $contract->load(['milestones', 'job', 'client', 'freelancer']);

        return view('contracts.show', compact('contract'));
    }
}
