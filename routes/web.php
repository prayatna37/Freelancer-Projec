<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FreelancerProfileController;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\JobTaskController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\PublicJobController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\Client\ProposalController as ClientProposalController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\MilestoneSubmissionController;
use App\Http\Controllers\ReviewController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public job listings
Route::get('/jobs', [PublicJobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [PublicJobController::class, 'show'])->name('jobs.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Main dashboard (redirects to role-specific dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Client routes
    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'clientDashboard'])->name('dashboard');
        Route::get('/profile', [ClientProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ClientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ClientProfileController::class, 'update'])->name('profile.update');

        // Job management
        Route::resource('jobs', JobTaskController::class);
        Route::post('/jobs/{job}/submit', [JobTaskController::class, 'submitForReview'])->name('jobs.submit');

        // Proposal management
        Route::get('/jobs/{job}/proposals', [ClientProposalController::class, 'index'])->name('jobs.proposals');
        Route::post('/proposals/{proposal}/shortlist', [ClientProposalController::class, 'shortlist'])->name('proposals.shortlist');
        Route::post('/proposals/{proposal}/reject', [ClientProposalController::class, 'reject'])->name('proposals.reject');
    });

    // Freelancer routes
    Route::middleware('role:freelancer')->prefix('freelancer')->name('freelancer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'freelancerDashboard'])->name('dashboard');
        Route::get('/profile', [FreelancerProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [FreelancerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [FreelancerProfileController::class, 'update'])->name('profile.update');
        Route::post('/verification', [FreelancerProfileController::class, 'submitVerification'])->name('verification.submit');

        // Proposals
        Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
        Route::get('/proposals/{proposal}', [ProposalController::class, 'show'])->name('proposals.show');
        Route::delete('/proposals/{proposal}', [ProposalController::class, 'destroy'])->name('proposals.destroy');
        Route::post('/jobs/{job}/proposals', [ProposalController::class, 'store'])->name('jobs.proposals.store');
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/export/{type}', [App\Http\Controllers\Admin\DashboardController::class, 'export'])->name('export');

        Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{verification}', [VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{verification}/approve', [VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{verification}/reject', [VerificationController::class, 'reject'])->name('verifications.reject');

        // Job moderation
        Route::get('/jobs/moderation', [JobModerationController::class, 'index'])->name('jobs.moderation');
        Route::get('/jobs/{job}/review', [JobModerationController::class, 'show'])->name('jobs.review');
        Route::post('/jobs/{job}/approve', [JobModerationController::class, 'approve'])->name('jobs.approve');
        Route::post('/jobs/{job}/reject', [JobModerationController::class, 'reject'])->name('jobs.reject');

        // Disputes
        Route::get('/disputes', [\App\Http\Controllers\Admin\DisputeController::class, 'index'])->name('disputes.index');
        Route::get('/disputes/{dispute}', [\App\Http\Controllers\Admin\DisputeController::class, 'show'])->name('disputes.show');
        Route::post('/disputes/{dispute}/resolve', [\App\Http\Controllers\Admin\DisputeController::class, 'resolve'])->name('disputes.resolve');
    });

    // Contract routes
    Route::resource('contracts', ContractController::class)->only(['index', 'show']);
    Route::post('/contracts/{contract}/milestones', [MilestoneController::class, 'store'])->name('contracts.milestones.store');
    Route::patch('/milestones/{milestone}/status', [MilestoneController::class, 'update'])->name('milestones.status');
    Route::post('/milestones/{milestone}/submissions', [MilestoneSubmissionController::class, 'store'])->name('milestones.submissions.store');

    // Hiring route
    Route::get('/proposals/{proposal}/hire', [ContractController::class, 'create'])->name('proposals.hire.create');
    Route::post('/proposals/{proposal}/hire', [ContractController::class, 'store'])->name('proposals.hire');

    // Portfolio routes (accessible by all authenticated users)
    Route::resource('portfolios', PortfolioController::class)->except(['show']);

    // Wallet
    Route::get('/wallet', [App\Http\Controllers\WalletController::class, 'index'])->name('wallet.index');

    // Reviews
    Route::post('/contracts/{contract}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Disputes
    Route::get('/contracts/{contract}/dispute/create', [\App\Http\Controllers\DisputeController::class, 'create'])->name('disputes.create');
    Route::post('/contracts/{contract}/dispute', [\App\Http\Controllers\DisputeController::class, 'store'])->name('disputes.store');
    Route::get('/disputes/{dispute}', [\App\Http\Controllers\DisputeController::class, 'show'])->name('disputes.show');
    // Inbox / Chat
    Route::get('/inbox', [ChatController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/{thread}', [ChatController::class, 'show'])->name('inbox.show');
    Route::post('/inbox/{thread}/messages', [ChatController::class, 'store'])->name('inbox.messages.store');
    Route::get('/inbox/create/{job}/{freelancer}', [ChatController::class, 'create'])->name('inbox.create');
});
