<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FreelancerProfile;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Display a listing of pending verifications
     */
    public function index()
    {
        $verifications = FreelancerProfile::with('user')
            ->where('verification_status', 'pending')
            ->whereNotNull('doc_type')
            ->latest()
            ->get();

        return view('admin.verifications.index', compact('verifications'));
    }

    /**
     * Display the specified verification
     */
    public function show(FreelancerProfile $verification)
    {
        $verification->load('user', 'skills');
        return view('admin.verifications.show', compact('verification'));
    }

    /**
     * Approve the verification
     */
    public function approve(FreelancerProfile $verification)
    {
        $verification->update([
            'verification_status' => 'verified',
            'verification_reason' => null,
        ]);

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Freelancer verified successfully!');
    }

    /**
     * Reject the verification
     */
    public function reject(Request $request, FreelancerProfile $verification)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $verification->update([
            'verification_status' => 'rejected',
            'verification_reason' => $validated['reason'],
        ]);

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Verification rejected with reason provided.');
    }
}
