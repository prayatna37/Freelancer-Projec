<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirect to role-specific dashboard
     */
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'client' => redirect()->route('client.dashboard'),
            'freelancer' => redirect()->route('freelancer.dashboard'),
            default => redirect()->route('login'),
        };
    }

    /**
     * Client dashboard
     */
    public function clientDashboard()
    {
        return view('dashboard.client');
    }

    /**
     * Freelancer dashboard
     */
    public function freelancerDashboard()
    {
        return view('dashboard.freelancer');
    }

    /**
     * Admin dashboard
     */
    public function adminDashboard()
    {
        return view('dashboard.admin');
    }
}
