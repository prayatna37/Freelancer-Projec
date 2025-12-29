<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class PublicJobController extends Controller
{
    /**
     * Display public job listings (only OPEN jobs)
     */
    public function index(Request $request)
    {
        $query = Job::with('client')
            ->open()
            ->latest('published_at');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by budget type
        if ($request->filled('budget_type')) {
            $query->where('budget_type', $request->budget_type);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $jobs = $query->paginate(12);
        $categories = Job::open()->distinct()->pluck('category');

        return view('jobs.index', compact('jobs', 'categories'));
    }

    /**
     * Display public job details
     */
    public function show(Job $job)
    {
        // Only show OPEN jobs publicly
        if (!$job->isOpen()) {
            abort(404);
        }

        $job->load('client', 'attachments');
        return view('jobs.show', compact('job'));
    }
}
