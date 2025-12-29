<?php

namespace App\Http\Controllers;

use App\Models\ClientProfile;
use Illuminate\Http\Request;

class ClientProfileController extends Controller
{
    /**
     * Display the client's profile
     */
    public function show()
    {
        $user = auth()->user();
        $profile = $user->clientProfile;

        if (!$profile) {
            $profile = $user->clientProfile()->create();
        }

        return view('client.profile.show', compact('profile'));
    }

    /**
     * Show the form for editing the profile
     */
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->clientProfile;

        if (!$profile) {
            $profile = $user->clientProfile()->create();
        }

        return view('client.profile.edit', compact('profile'));
    }

    /**
     * Update the client's profile
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
            'billing_email' => 'nullable|email|max:255',
        ]);

        $profile = auth()->user()->clientProfile;
        $profile->update($validated);

        return redirect()->route('client.profile.show')
            ->with('success', 'Profile updated successfully!');
    }
}
