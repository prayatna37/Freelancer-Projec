@extends('layouts.app')

@section('title', 'Admin Analytics')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3">Platform Analytics</h2>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-download"></i> Export Data
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.export', 'jobs') }}">Jobs (CSV)</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.export', 'contracts') }}">Contracts (CSV)</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.export', 'disputes') }}">Disputes (CSV)</a></li>
                </ul>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-primary border-start border-4">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2">Total Hires</h6>
                        <h2 class="display-6 fw-bold">{{ $hiresCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-success border-start border-4">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2">Escrow Held</h6>
                        <h2 class="display-6 fw-bold">${{ number_format($escrowHeld) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-info border-start border-4">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2">Escrow Released</h6>
                        <h2 class="display-6 fw-bold">${{ number_format($escrowReleased) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-danger border-start border-4">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2">Dispute Rate</h6>
                        <h2 class="display-6 fw-bold">{{ number_format($disputeRate, 1) }}%</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Job Stats -->
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Job Statistics</h5>
                    </div>
                    <div class="card-body">
                        @if(count($jobStats) > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($jobStats as $state => $count)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-capitalize">{{ str_replace('_', ' ', $state) }}</span>
                                        <span class="badge bg-primary">{{ $count }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted text-center py-4">No job data available.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Freelancers -->
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Top Rated Freelancers</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Rating</th>
                                    <th>Reviews</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topFreelancers as $freelancer)
                                    <tr>
                                        <td>{{ $freelancer->name }}</td>
                                        <td>
                                            <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                            {{ number_format($freelancer->avg_rating, 1) }}
                                        </td>
                                        <td>{{ $freelancer->rating_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No rated freelancers yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection