<?php

namespace App\Http\Controllers;

use App\Models\FreelancerProfile;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FreelancerProfileController extends Controller
{
    /**
     * Display the freelancer's profile
     */
    public function show()
    {
        $user = auth()->user();
        $profile = $user->freelancerProfile()->with('skills')->first();

        if (!$profile) {
            $profile = $user->freelancerProfile()->create([
                'verification_status' => 'pending'
            ]);
        }

        return view('freelancer.profile.show', compact('profile'));
    }

    /**
     * Show the form for editing the profile
     */
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->freelancerProfile()->with('skills')->first();

        if (!$profile) {
            $profile = $user->freelancerProfile()->create([
                'verification_status' => 'pending'
            ]);
        }

        $skills = Skill::all();
        $selectedSkills = $profile->skills->pluck('id')->toArray();

        return view('freelancer.profile.edit', compact('profile', 'skills', 'selectedSkills'));
    }

    /**
     * Update the freelancer's profile
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'bio' => 'nullable|string|max:5000',
            'hourly_rate' => 'nullable|numeric|min:0|max:99999.99',
            'location' => 'nullable|string|max:255',
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
        ]);

        $profile = auth()->user()->freelancerProfile;

        $profile->update([
            'bio' => $validated['bio'] ?? null,
            'hourly_rate' => $validated['hourly_rate'] ?? null,
            'location' => $validated['location'] ?? null,
        ]);

        // Sync skills
        if (isset($validated['skills'])) {
            $profile->skills()->sync($validated['skills']);
        } else {
            $profile->skills()->detach();
        }

        return redirect()->route('freelancer.profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Submit KYC verification
     */
    public function submitVerification(Request $request)
    {
        $validated = $request->validate([
            'doc_type' => 'required|string|in:ID Card,Passport,Driver License',
            'doc_number' => 'required|string|max:255',
            'doc_attachment' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $profile = auth()->user()->freelancerProfile;

        // Upload document
        if ($request->hasFile('doc_attachment')) {
            // Delete old document if exists
            if ($profile->doc_attachment) {
                Storage::disk('public')->delete($profile->doc_attachment);
            }

            $path = $request->file('doc_attachment')->store('kyc_documents', 'public');
            $validated['doc_attachment'] = $path;
        }

        $profile->update([
            'doc_type' => $validated['doc_type'],
            'doc_number' => $validated['doc_number'],
            'doc_attachment' => $validated['doc_attachment'],
            'verification_status' => 'pending',
            'verification_reason' => null,
        ]);

        return redirect()->route('freelancer.profile.show')
            ->with('success', 'Verification documents submitted successfully! Please wait for admin approval.');
    }
}
