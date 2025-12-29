@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="display-5">
                        <i class="bi bi-shield-check text-danger"></i> Admin Dashboard
                    </h1>
                    <span class="badge bg-danger fs-6">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card border-danger">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill text-danger" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Total Users</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\User::count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-person-workspace text-primary" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Clients</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\User::where('role', 'client')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-briefcase-fill text-success" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Freelancers</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\User::where('role', 'freelancer')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-folder-fill text-warning" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Projects</h5>
                        <p class="display-6 fw-bold">0</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-gear"></i> System Management</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-people"></i> Manage Users
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-folder"></i> Manage Projects
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-cash-stack"></i> Payments & Transactions
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-flag"></i> Reported Issues
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-graph-up"></i> Platform Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-check-circle"></i> Active Projects</span>
                                    <span class="badge bg-success">0</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-hourglass"></i> Pending Approvals</span>
                                    <span class="badge bg-warning">0</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-currency-dollar"></i> Total Revenue</span>
                                    <span class="badge bg-primary">$0</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-star-fill"></i> Avg Rating</span>
                                    <span class="badge bg-info">N/A</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-danger">
                    <h5 class="alert-heading"><i class="bi bi-shield-check"></i> Welcome to the Admin Dashboard!</h5>
                    <p>You have full access to manage users, projects, and platform settings. This is a demo dashboard
                        showing the role-based access control in action.</p>
                    <hr>
                    <p class="mb-0"><strong>Logged in as:</strong> {{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection