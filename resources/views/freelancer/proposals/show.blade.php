@extends('layouts.app')

@section('title', 'Proposal Details')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-file-text"></i> Proposal Details</h4>
                        <span class="badge bg-light text-dark">{{ ucfirst($proposal->status) }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-3">
                            For Job:
                            <a href="{{ route('jobs.show', $proposal->job) }}" class="text-decoration-none">
                                {{ $proposal->job->title }}
                            </a>
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Proposed Price</h6>
                                <p class="h5">${{ number_format($proposal->proposed_price, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Timeline</h6>
                                <p class="h5">{{ $proposal->proposed_timeline }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-muted">Cover Letter</h6>
                            <div class="p-3 bg-light rounded">
                                {!! nl2br(e($proposal->cover_letter)) !!}
                            </div>
                        </div>

                        <div class="border-top pt-3 text-muted small">
                            Submitted: {{ $proposal->created_at->format('M d, Y H:i') }}
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('freelancer.proposals.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to My Proposals
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection