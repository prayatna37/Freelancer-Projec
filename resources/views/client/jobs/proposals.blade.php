@extends('layouts.app')

@section('title', 'Proposals - ' . $job->title)

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1"><i class="bi bi-people"></i> Proposals</h2>
                <p class="text-muted mb-0">For Job: <strong>{{ $job->title }}</strong></p>
            </div>
            <a href="{{ route('client.jobs.show', $job) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Job
            </a>
        </div>

        @if($proposals->count() > 0)
            <div class="row">
                @foreach($proposals as $proposal)
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100 shadow-sm {{ $proposal->isShortlisted() ? 'border-success' : '' }}">
                            <div
                                class="card-header d-flex justify-content-between align-items-center {{ $proposal->isShortlisted() ? 'bg-success text-white' : '' }}">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="h5 mb-0">{{ $proposal->freelancer->name }}</span>
                                    @if($proposal->freelancer->freelancerProfile->isVerified())
                                        <i class="bi bi-patch-check-fill {{ $proposal->isShortlisted() ? 'text-white' : 'text-primary' }}"
                                            title="Verified Freelancer"></i>
                                    @endif
                                </div>
                                <span class="badge {{ $proposal->isShortlisted() ? 'bg-light text-success' : 'bg-secondary' }}">
                                    {{ ucfirst($proposal->status) }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <h6 class="text-muted mb-1">Bid Amount</h6>
                                        <span class="h5 text-primary">${{ number_format($proposal->proposed_price, 2) }}</span>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Timeline</h6>
                                        <span class="h5">{{ $proposal->proposed_timeline }}</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Skills</h6>
                                    @foreach($proposal->freelancer->freelancerProfile->skills as $skill)
                                        <span class="badge bg-secondary opacity-75">{{ $skill->name }}</span>
                                    @endforeach
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Cover Letter</h6>
                                    <p class="small text-muted mb-0">
                                        {{ Str::limit($proposal->cover_letter, 150) }}
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#proposalModal{{ $proposal->id }}">Read
                                            more</a>
                                    </p>
                                </div>
                            </div>
                            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $proposal->created_at->diffForHumans() }}</small>
                                <div class="d-flex gap-2">
                                    @if(!$proposal->isRejected())
                                        @if(!$proposal->isShortlisted())
                                            <form action="{{ route('client.proposals.shortlist', $proposal) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-star"></i> Shortlist
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('client.proposals.reject', $proposal) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Reject this proposal?')">
                                                <i class="bi bi-x"></i> Reject
                                            </button>
                                        </form>
                                    @endif

                                    @if(!$proposal->isRejected())
                                        <form
                                            action="{{ route('chat.create', ['job' => $job, 'freelancer' => $proposal->freelancer]) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Message Freelancer">
                                                <i class="bi bi-chat"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="proposalModal{{ $proposal->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Proposal from {{ $proposal->freelancer->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <h6>Cover Letter</h6>
                                    <p>{!! nl2br(e($proposal->cover_letter)) !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No proposals received yet.
            </div>
        @endif
    </div>
@endsection