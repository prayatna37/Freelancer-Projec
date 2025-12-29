<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Job;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, Contract $contract)
    {
        // 1. Authorization: Only Client can review
        if (auth()->id() !== $contract->client_id) {
            abort(403, 'Only clients can leave reviews.');
        }

        // 2. Validation: Contract must be COMPLETED
        if ($contract->status !== 'completed') {
            return back()->with('error', 'You can only leave a review for completed contracts.');
        }

        // 3. Validation: One review per contract
        $existingReview = Review::where('contract_id', $contract->id)
            ->where('client_id', auth()->id())
            ->first();
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this contract.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $contract) {
            // Create Review
            $review = Review::create([
                'job_id' => $contract->job_id,
                'contract_id' => $contract->id,
                'client_id' => auth()->id(),
                'freelancer_id' => $contract->freelancer_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            // Create Rating Stats for Freelancer
            $freelancer = $contract->freelancer;

            // Recalculate average
            // New Avg = ((Old Avg * Old Count) + New Rating) / New Count
            // Or simpler: just re-query. For scale, incremental is better, for accuracy/mvp, re-query is fine.
            // Let's do re-query to be safe against concurrency drift in MVP (or use avg aggregate)

            $newAvg = Review::where('freelancer_id', $freelancer->id)->avg('rating');
            $newCount = Review::where('freelancer_id', $freelancer->id)->count();

            $freelancer->update([
                'avg_rating' => $newAvg,
                'rating_count' => $newCount,
            ]);

            // Close the Job (if not already closed, though it should be closed by completion logic)
            // But let's reinforce it
            if ($contract->job->state !== 'closed') {
                $contract->job->update(['state' => 'closed']);
            }
        });

        return back()->with('success', 'Review submitted successfully!');
    }
}
