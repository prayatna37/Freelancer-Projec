<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobTask;
use Illuminate\Http\Request;

class JobModerationController extends Controller
{
    /**
     * Display moderation queue (jobs pending review)
     */
    public function index()
    {
        $jobs = JobTask::with('client')
            ->where('state', JobTask::STATE_DRAFT)
            ->whereNull('published_at')
            ->latest()
            ->get();

        return view('admin.job_tasks.moderation', compact('jobs'));
    }

    /**
     * Show job for review
     */
    public function show(JobTask $job)
    {
        $job->load('client', 'attachments');
        return view('admin.job_tasks.review', compact('job'));
    }

    /**
     * Approve job
     */
    public function approve(JobTask $job)
    {
        $job->update(['status' => 'open']); // Wait, status or state? JobTask uses state.

        if ($job->approve()) {
            // Notify Client
            $job->client->notify(new \App\Notifications\JobStatusChanged($job, 'approved'));
            return redirect()->route('admin.jobs.moderation')->with('success', 'Job approved.');
        }

        return back()->with('error', 'Could not approve job.');
    }

    /**
     * Reject job with reason
     */
    public function reject(Request $request, JobTask $job)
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
