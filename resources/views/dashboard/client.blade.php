@extends('layouts.app')

@section('title', 'Client Dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="display-5">
                        <i class="bi bi-person-workspace text-primary"></i> Client Dashboard
                    </h1>
                    <span class="badge bg-primary fs-6">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-folder-plus text-primary" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Active Projects</h5>
                        <p class="display-6 fw-bold">0</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-people text-success" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Hired Freelancers</h5>
                        <p class="display-6 fw-bold">0</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="bi bi-cash-stack text-info" style="font-size: 3rem;"></i>
                        <h5 class="card-title mt-3">Total Spent</h5>
                        <p class="display-6 fw-bold">$0</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-list-task"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="{{ route('client.jobs.create') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-plus-circle"></i> Post a New Project
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-search"></i> Browse Freelancers
                            </a>
                            <a href="{{ route('client.jobs.index') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-folder"></i> View My Projects
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="bi bi-chat-dots"></i> Messages
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <h5 class="alert-heading"><i class="bi bi-info-circle"></i> Welcome to Your Client Dashboard!</h5>
                    <p>From here, you can post projects, hire freelancers, and manage your ongoing work. This is a demo
                        dashboard showing the role-based access control in action.</p>
                    <hr>
                    <p class="mb-0"><strong>Logged in as:</strong> {{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection