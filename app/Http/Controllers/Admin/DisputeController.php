<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Services\WalletService;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function index()
    {
        $disputes = Dispute::with(['opener', 'job'])->where('status', 'open')->latest()->paginate(10);
        return view('admin.disputes.index', compact('disputes'));
    }

    public function show(Dispute $dispute)
    {
        return view('admin.disputes.show', compact('dispute'));
    }

    public function resolve(Request $request, Dispute $dispute)
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:0',
            'release_amount' => 'required|numeric|min:0',
            'notes' => 'required|string',
        ]);

        // Logic handled by service
        $this->walletService->resolveDispute(
            $dispute,
            $request->refund_amount,
            $request->release_amount,
            $request->notes
        );

        // Notify Both Parties
        $dispute->opener->notify(new \App\Notifications\DisputeStatusUpdated($dispute, 'resolved'));
        $dispute->against->notify(new \App\Notifications\DisputeStatusUpdated($dispute, 'resolved'));

        return redirect()->route('admin.disputes.index')->with('success', 'Dispute resolved successfully.');
    }
}
