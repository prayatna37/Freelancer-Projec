@extends('layouts.app')

@section('title', 'Dispute Details')

@section('content')
    <div class="container">
        <div class="card shadow border-danger">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Dispute #{{ $dispute->id }}</h4>
                <span class="badge bg-white text-danger">{{ strtoupper($dispute->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5>Reason: {{ $dispute->reason }}</h5>
                        <p class="lead">{{ $dispute->description }}</p>

                        @if($dispute->attachments->count() > 0)
                            <hr>
                            <h6>Attachments:</h6>
                            <ul>
                                @foreach($dispute->attachments as $att)
                                    <li><a href="{{ asset('storage/' . $att->path) }}" target="_blank">View Evidence</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="col-md-4 border-start">
                        <p><strong>Contract:</strong> {{ $dispute->contract->title }}</p>
                        <p><strong>Opened By:</strong> {{ $dispute->opener->name }}</p>
                        <p><strong>Against:</strong> {{ $dispute->against->name }}</p>
                        <p><strong>Date:</strong> {{ $dispute->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                @if($dispute->status === 'resolved')
                    <div class="alert alert-success mt-4">
                        <h5><i class="bi bi-check-circle"></i> Resolved</h5>
                        <p><strong>Notes:</strong> {{ $dispute->resolution_notes }}</p>
                        <p>
                            Refunded to Client: <strong>${{ number_format($dispute->refund_amount, 2) }}</strong><br>
                            Released to Freelancer: <strong>${{ number_format($dispute->release_amount, 2) }}</strong>
                        </p>
                    </div>
                @else
                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-clock"></i> This dispute is currently under review by an administrator.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection