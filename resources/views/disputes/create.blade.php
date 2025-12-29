@extends('layouts.app')

@section('title', 'Open a Dispute')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">Open a Dispute</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Dispute for Contract: <strong>{{ $contract->title }}</strong><br>
                            Job: {{ $contract->job->title }}
                        </p>

                        <form action="{{ route('disputes.store', $contract) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Reason for Dispute</label>
                                <input type="text" name="reason" class="form-control"
                                    placeholder="e.g. Unresponsive, Poor Quality, Non-payment" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Detailed Description</label>
                                <textarea name="description" class="form-control" rows="5"
                                    placeholder="Please explain the issue in detail..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Attachment (Optional Evidence)</label>
                                <input type="file" name="attachment" class="form-control">
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('contracts.show', $contract) }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-danger">Submit Dispute</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection