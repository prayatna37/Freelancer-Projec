@extends('layouts.app')

@section('title', 'Resolve Dispute')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">Dispute #{{ $dispute->id }}</h4>
                    </div>
                    <div class="card-body">
                        <h5>Reason: {{ $dispute->reason }}</h5>
                        <p class="lead">{{ $dispute->description }}</p>

                        @if($dispute->attachments->count() > 0)
                            <hr>
                            <h6>Evidence:</h6>
                            <ul>
                                @foreach($dispute->attachments as $att)
                                    <li><a href="{{ asset('storage/' . $att->path) }}" target="_blank">View File</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Resolution Form -->
                <div class="card shadow border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Resolution & Funds Distribution</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST">
                            @csrf

                            <div class="alert alert-info">
                                <strong>Total Contract Value:</strong>
                                ${{ number_format($dispute->contract->milestones->sum('amount'), 2) }} (Approx)<br>
                                Ensure the split amounts don't exceed available escrow.
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Client Refund Amount ($)</label>
                                    <input type="number" step="0.01" name="refund_amount" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Freelancer Payout Amount ($)</label>
                                    <input type="number" step="0.01" name="release_amount" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Resolution Notes (Visible to users)</label>
                                <textarea name="notes" class="form-control" rows="3" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Resolve & Transfer Funds</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">Context</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Job:</strong> <a href="{{ route('jobs.show', $dispute->job) }}"
                                target="_blank">{{ $dispute->job->title }}</a></p>
                        <p><strong>Opened By:</strong> {{ $dispute->opener->name }}</p>
                        <p><strong>Against:</strong> {{ $dispute->against->name }}</p>
                        <hr>
                        <p class="small text-muted">Review the evidence carefully before engaging in financial transactions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection