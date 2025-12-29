@extends('layouts.app')

@section('title', 'Freelancer Dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="display-5">
                        <i class="bi bi-briefcase text-success"></i> Freelancer Dashboard
                    </h1>
                    <span class="badge bg-success fs-6">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-briefcase-fill text-success" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Active Jobs</h5>
                        <p class="display-6 fw-bold">0</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle text-primary" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Completed Jobs</h5>
                        <p class="display-6 fw-bold">0</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar text-warning" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Total Earned</h5>
                        <p class="display-6 fw-bold">$0</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-list-task"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="{{ route('jobs.index') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-search"></i> Browse Available Projects
                            </a>
                            <a href="{{ route('freelancer.proposals.index') }}"
                                class="list-group-item list-group-item-action">
                                <i class="bi bi-file-earmark-text"></i> Submit Proposals
                            </a>
                            <a href="{{ route('contracts.index') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-briefcase"></i> My Active Jobs
                            </a>
                            <a href="{{ route('freelancer.profile.edit') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-person-badge"></i> Update Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-success">
                    <h5 class="alert-heading"><i class="bi bi-info-circle"></i> Welcome to Your Freelancer Dashboard!</h5>
                    <p>From here, you can browse projects, submit proposals, and manage your active jobs. This is a demo
                        dashboard showing the role-based access control in action.</p>
                    <hr>
                    <p class="mb-0"><strong>Logged in as:</strong> {{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection