@extends('layouts.app')

@section('title', 'Review Verification')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0"><i class="bi bi-person-badge"></i> Freelancer Profile</h4>
                    </div>
                    <div class="card-body">
                        <h5>{{ $verification->user->name }}</h5>
                        <p class="text-muted">{{ $verification->user->email }}</p>

                        <hr>

                        <div class="mb-3">
                            <h6 class="text-muted">Bio</h6>
                            <p>{{ $verification->bio ?? 'No bio' }}</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Hourly Rate</h6>
                                <p>${{ number_format($verification->hourly_rate ?? 0, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Location</h6>
                                <p>{{ $verification->location ?? 'Not specified' }}</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted">Skills</h6>
                            @if($verification->skills->count() > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($verification->skills as $skill)
                                        <span class="badge bg-primary">{{ $skill->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No skills</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> KYC Documents</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Document Type:</strong> {{ $verification->doc_type }}</p>
                        <p><strong>Document Number:</strong> {{ $verification->doc_number }}</p>

                        @if($verification->doc_attachment)
                            <a href="{{ Storage::url($verification->doc_attachment) }}" target="_blank"
                                class="btn btn-sm btn-outline-primary w-100 mb-3">
                                <i class="bi bi-download"></i> View Document
                            </a>
                        @endif

                        <hr>

                        <form action="{{ route('admin.verifications.approve', $verification) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Approve
                            </button>
                        </form>

                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal"
                            data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle"></i> Reject
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.verifications.reject', $verification) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Reject Verification</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Rejection *</label>
                            <textarea class="form-control" id="reason" name="reason" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection