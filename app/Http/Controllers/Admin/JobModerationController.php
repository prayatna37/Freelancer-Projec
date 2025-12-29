<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobModerationController extends Controller
{
    /**
     * Display moderation queue (jobs pending review)
     */
    public function index()
    {
        $jobs = Job::with('client')
            ->where('state', Job::STATE_DRAFT)
            ->whereNull('published_at')
            ->latest()
            ->get();

        return view('admin.jobs.moderation', compact('jobs'));
    }

    /**
     * Show job for review
     */
    public function show(Job $job)
    {
        $job->load('client', 'attachments');
        return view('admin.jobs.review', compact('job'));
    }

    /**
     * Approve job
     */
    public function approve(Job $job)
    {
        $job->update(['status' => 'open']);

        // Notify Client
        $job->client->notify(new \App\Notifications\JobStatusChanged($job, 'approved'));

        return redirect()->route('admin.jobs.moderation')->with('success', 'Job approved.');
    }

    /**
     * Reject job with reason
     */
    public function reject(Request $request, Job $job)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        if ($job->reject($validated['reason'])) {
            return redirect()->route('admin.jobs.moderation')
                ->with('success', 'Job rejected with feedback provided.');
        }

        return back()->with('error', 'Cannot reject this job.');
    }
}
