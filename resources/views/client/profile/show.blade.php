@extends('layouts.app')

@section('title', 'Client Profile')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-building"></i> My Profile</h4>
                        <a href="{{ route('client.profile.edit') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-muted">Company Name</h6>
                            <p>{{ $profile->company_name ?? 'Not specified' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted">Address</h6>
                            <p>{{ $profile->address ?? 'Not specified' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted">Billing Email</h6>
                            <p>{{ $profile->billing_email ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection