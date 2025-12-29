<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobAttachment;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Display a listing of client's jobs
     */
    public function index()
    {
        $jobs = auth()->user()->jobs()->withCount('proposals')->latest()->get();
        return view('client.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new job
     */
    public function create()
    {
        $skills = Skill::all();
        $categories = ['Web Development', 'Mobile Development', 'Design', 'Writing', 'Marketing', 'Data Science', 'Other'];
        return view('client.jobs.create', compact('skills', 'categories'));
    }

    /**
     * Store a newly created job (as DRAFT)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'required_skills' => 'nullable|array',
            'budget_type' => 'required|in:fixed,hourly',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|gte:budget_min',
            'timeline' => 'nullable|string|max:255',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $job = Job::create([
            'client_id' => auth()->id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'required_skills' => $validated['required_skills'] ?? [],
            'budget_type' => $validated['budget_type'],
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
            'state' => Job::STATE_DRAFT,
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('job_attachments', 'public');
                JobAttachment::create([
                    'job_id' => $job->id,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job created as draft successfully!');
    }

    /**
     * Display the specified job
     */
    public function show(Job $job)
    {
        $this->authorize('view', $job);
        $job->load('attachments');
        return view('client.jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified job
     */
    public function edit(Job $job)
    {
        $this->authorize('update', $job);
        $skills = Skill::all();
        $categories = ['Web Development', 'Mobile Development', 'Design', 'Writing', 'Marketing', 'Data Science', 'Other'];
        $job->load('attachments');
        return view('client.jobs.edit', compact('job', 'skills', 'categories'));
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'required_skills' => 'nullable|array',
            'budget_type' => 'required|in:fixed,hourly',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|gte:budget_min',
            'timeline' => 'nullable|string|max:255',
            'attachments.*' => 'nullable|file|max:10240',
            'remove_attachments' => 'nullable|array',
        ]);

        $job->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'required_skills' => $validated['required_skills'] ?? [],
            'budget_type' => $validated['budget_type'],
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
        ]);

        // Remove selected attachments
        if ($request->has('remove_attachments')) {
            JobAttachment::whereIn('id', $request->remove_attachments)->delete();
        }

        // Add new attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('job_attachments', 'public');
                JobAttachment::create([
                    'job_id' => $job->id,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('client.jobs.show', $job)
            ->with('success', 'Job updated successfully!');
    }

    /**
     * Remove the specified job
     */
    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);
        $job->delete();

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    /**
     * Submit job for admin review
     */
    public function submitForReview(Job $job)
    {
        $this->authorize('submitForReview', $job);

        if ($job->submitForReview()) {
            return redirect()->route('client.jobs.show', $job)
                ->with('success', 'Job submitted for review! Admin will review it shortly.');
        }

        return back()->with('error', 'Cannot submit this job for review.');
    }
}
