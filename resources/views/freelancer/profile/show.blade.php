@extends('layouts.app')

@section('title', 'Freelancer Profile')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-person-badge"></i> My Profile</h4>
                        <a href="{{ route('freelancer.profile.edit') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </a>
                    </div>
                    <div class="card-body">
                        <!-- Rating Badge -->
                        <div class="mb-3">
                            <span class="badge bg-warning text-dark fs-6"
                                title="{{ auth()->user()->rating_count }} reviews">
                                <i class="bi bi-star-fill"></i> {{ number_format(auth()->user()->avg_rating, 1) }}
                            </span>
                            <span class="text-muted small ms-1">({{ auth()->user()->rating_count }} reviews)</span>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted">Bio</h6>
                            <p>{{ $profile->bio ?? 'No bio added yet.' }}</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Hourly Rate</h6>
                                <p class="h5 text-success">
                                    {{ $profile->hourly_rate ? '$' . number_format($profile->hourly_rate, 2) : 'Not set' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Location</h6>
                                <p>{{ $profile->location ?? 'Not specified' }}</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted">Skills</h6>
                            @if($profile->skills->count() > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($profile->skills as $skill)
                                        <span class="badge bg-primary">{{ $skill->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No skills added yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-shield-check"></i> Verification Status</h5>
                    </div>
                    <div class="card-body">
                        @if($profile->isVerified())
                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-circle-fill"></i> <strong>Verified</strong>
                                <p class="mb-0 mt-2 small">Your profile is verified!</p>
                            </div>
                        @elseif($profile->isPending())
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-clock-fill"></i> <strong>Pending</strong>
                                <p class="mb-0 mt-2 small">Your verification is under review.</p>
                            </div>
                        @elseif($profile->isRejected())
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-x-circle-fill"></i> <strong>Rejected</strong>
                                <p class="mb-0 mt-2 small">{{ $profile->verification_reason }}</p>
                            </div>
                        @endif

                        @if($profile->doc_type)
                            <hr>
                            <p class="mb-1"><strong>Document:</strong> {{ $profile->doc_type }}</p>
                            <p class="mb-0"><strong>Number:</strong> {{ $profile->doc_number }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection