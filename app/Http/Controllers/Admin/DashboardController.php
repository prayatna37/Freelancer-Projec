<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Dispute;
use App\Models\JobTask;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI: Job Stats
        $jobStats = JobTask::select('state', DB::raw('count(*) as total'))
            ->groupBy('state')
            ->pluck('total', 'state')
            ->toArray();

        // KPI: Activity
        $proposalsCount = Proposal::count();
        $hiresCount = Contract::count();

        // KPI: Financials (Escrow)
        // Approximate calculation based on Milestone status
        // Escrow Held = Active/Submitted Milestones Amount
        // Released = Approved Milestones Amount
        $escrowHeld = DB::table('milestones')
            ->whereIn('status', ['active', 'submitted', 'revision_requested'])
            ->sum('amount');

        $escrowReleased = DB::table('milestones')
            ->where('status', 'approved')
            ->sum('amount');

        // KPI: Dispute Rate
        $disputeCount = Dispute::count();
        $disputeRate = ($hiresCount > 0) ? ($disputeCount / $hiresCount) * 100 : 0;

        // KPI: Top Freelancers
        $topFreelancers = User::where('role', 'freelancer')
            ->where('rating_count', '>', 0)
            ->orderByDesc('avg_rating')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'jobStats',
            'proposalsCount',
            'hiresCount',
            'escrowHeld',
            'escrowReleased',
            'disputeRate',
            'topFreelancers'
        ));
    }

    /**
     * Export sensitive data to CSV.
     */
    public function export(Request $request, $type)
    {
        $fileName = $type . '_export_' . date('Y-m-d_H-i') . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($type) {
            $file = fopen('php://output', 'w');

            if ($type === 'jobs') {
                fputcsv($file, ['ID', 'Title', 'Client', 'Status', 'Created At']);
                JobTask::with('client')->chunk(100, function ($jobs) use ($file) {
                    foreach ($jobs as $job) {
                        fputcsv($file, [$job->id, $job->title, $job->client->name, $job->state, $job->created_at]);
                    }
                });
            } elseif ($type === 'contracts') {
                fputcsv($file, ['ID', 'Job', 'Client', 'Freelancer', 'Status', 'Started At']);
                Contract::with(['job', 'client', 'freelancer'])->chunk(100, function ($contracts) use ($file) {
                    foreach ($contracts as $contract) {
                        fputcsv($file, [$contract->id, $contract->job->title, $contract->client->name, $contract->freelancer->name, $contract->status, $contract->started_at]);
                    }
                });
            } elseif ($type === 'disputes') {
                fputcsv($file, ['ID', 'Job', 'Opener', 'Reason', 'Status', 'Date']);
                Dispute::with(['job', 'opener'])->chunk(100, function ($disputes) use ($file) {
                    foreach ($disputes as $dispute) {
                        fputcsv($file, [$dispute->id, $dispute->job->title, $dispute->opener->name, $dispute->reason, $dispute->status, $dispute->created_at]);
                    }
                });
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
