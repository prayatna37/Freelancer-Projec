@extends('layouts.app')

@section('title', $contract->title)

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">{{ $contract->title }}</h2>
                        <p class="text-muted mb-0">
                            {{ auth()->id() === $contract->client_id ? 'Freelancer: ' . $contract->freelancer->name : 'Client: ' . $contract->client->name }}
                            &nbsp;|&nbsp; Started: {{ $contract->started_at->format('M d, Y') }}
                        </p>
                    </div>
                    <div>
                        <span class="badge bg-{{ $contract->isActive() ? 'success' : 'secondary' }} fs-5">
                            {{ ucfirst($contract->status) }}
                        </span>
                        <!-- Link to Chat -->
                        @php
                            $thread = \App\Models\ChatThread::where('job_id', $contract->job_id)
                                ->where('client_id', $contract->client_id)
                                ->where('freelancer_id', $contract->freelancer_id)
                                ->first();
                        @endphp
                        @if($thread)
                            <a href="{{ route('inbox.show', $thread) }}" class="btn btn-outline-primary ms-3">
                                <i class="bi bi-chat-dots"></i> Message
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Section (If Completed) -->
        @if($contract->status === 'completed')
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning-subtle text-warning-emphasis">
                    <h5 class="mb-0">Contract Feedback</h5>
                </div>
                <div class="card-body">
                    @php
                        $clientReview = $contract->reviews->where('client_id', $contract->client_id)->first();
                    @endphp

                    @if($clientReview)
                        <!-- Display Review -->
                        <div class="d-flex gap-3">
                            <div class="fs-1 text-warning">
                                @for($i = 0; $i < $clientReview->rating; $i++) ★ @endfor
                                @for($i = $clientReview->rating; $i < 5; $i++) ☆ @endfor
                            </div>
                            <div>
                                <h5 class="mb-1">Client Review</h5>
                                <p class="mb-0">{{ $clientReview->comment }}</p>
                                <small class="text-muted">Posted on {{ $clientReview->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                    @elseif(auth()->id() === $contract->client_id)
                        <!-- Review Form -->
                        <p>The contract is complete. Please rate your experience with the freelancer.</p>
                        <form action="{{ route('reviews.store', $contract) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-input fs-3 text-warning" style="cursor: pointer;">
                                    <input type="hidden" name="rating" id="ratingValue" required>
                                    <span
                                        onclick="document.getElementById('ratingValue').value=1; this.parentNode.querySelectorAll('span').forEach((s,i) => s.innerHTML = i < 1 ? '★' : '☆');">☆</span>
                                    <span
                                        onclick="document.getElementById('ratingValue').value=2; this.parentNode.querySelectorAll('span').forEach((s,i) => s.innerHTML = i < 2 ? '★' : '☆');">☆</span>
                                    <span
                                        onclick="document.getElementById('ratingValue').value=3; this.parentNode.querySelectorAll('span').forEach((s,i) => s.innerHTML = i < 3 ? '★' : '☆');">☆</span>
                                    <span
                                        onclick="document.getElementById('ratingValue').value=4; this.parentNode.querySelectorAll('span').forEach((s,i) => s.innerHTML = i < 4 ? '★' : '☆');">☆</span>
                                    <span
                                        onclick="document.getElementById('ratingValue').value=5; this.parentNode.querySelectorAll('span').forEach((s,i) => s.innerHTML = i < 5 ? '★' : '☆');">☆</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comment</label>
                                <textarea name="comment" class="form-control" rows="3"
                                    placeholder="Describe your experience..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    @else
                        <p class="text-muted">Waiting for client review.</p>
                    @endif
                </div>
            </div>
        @endif

        <!-- Milestones -->
        <h4 class="mb-3">Milestones</h4>
        <div class="card shadow-sm">
            <ul class="list-group list-group-flush">
                @foreach($contract->milestones as $milestone)
                    <li class="list-group-item p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">{{ $milestone->title }}</h5>
                                <strong class="text-primary fs-5">${{ number_format($milestone->amount, 2) }}</strong>
                                <span class="badge bg-light text-success border border-success ms-1"
                                    title="Funds held in Escrow">
                                    <i class="bi bi-shield-check"></i> Funded
                                </span>
                                @if($milestone->due_date)
                                    <span class="text-muted ms-2 small">Due: {{ $milestone->due_date->format('M d') }}</span>
                                @endif
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ $milestone->getStatusColor() }} mb-2 d-block">
                                    {{ str_replace('_', ' ', ucfirst($milestone->status)) }}
                                </span>

                                <!-- Actions Based on Role & Status -->
                                @if(auth()->id() === $contract->freelancer_id)
                                    @if($milestone->status === 'active' || $milestone->status === 'revision_requested')
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#submitModal{{ $milestone->id }}">
                                            Submit Work
                                        </button>

                                        <!-- Submission Modal -->
                                        <div class="modal fade" id="submitModal{{ $milestone->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('milestones.submissions.store', $milestone) }}" method="POST"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Submit Work for: {{ $milestone->title }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <div class="mb-3">
                                                                <label class="form-label">Message / Notes</label>
                                                                <textarea name="notes" class="form-control" rows="3"></textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Attachment</label>
                                                                <input type="file" name="attachment" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                @elseif(auth()->id() === $contract->client_id)
                                    @if($milestone->status === 'submitted')
                                        <div class="d-flex flex-column align-items-end gap-2">
                                            @if($milestone->submissions->count() > 0)
                                                <div class="alert alert-info py-2 px-3 mb-0 text-start">
                                                    <small>
                                                        <strong>Latest Submission:</strong><br>
                                                        {{ $milestone->submissions->last()->notes }}
                                                        @if($milestone->submissions->last()->attachment_path)
                                                            <br><a
                                                                href="{{ asset('storage/' . $milestone->submissions->last()->attachment_path) }}"
                                                                target="_blank">View File</a>
                                                        @endif
                                                    </small>
                                                </div>
                                            @endif

                                            <div class="btn-group">
                                                <form action="{{ route('milestones.status', $milestone) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-sm btn-success">Approve & Pay</button>
                                                </form>
                                                <form action="{{ route('milestones.status', $milestone) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Request
                                                        Changes</button>
                                                </form>
                                            </div>
                                        </div>
                                    @elseif($milestone->status === 'pending')
                                        <span class="text-muted small">Pending Completion of previous</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <!-- Add Milestone (Client Only) -->
            @if(auth()->id() === $contract->client_id && $contract->isActive())
                <div class="card-footer bg-light">
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse"
                        data-bs-target="#addMilestoneForm">
                        + Add New Milestone
                    </button>
                    <div class="collapse mt-3" id="addMilestoneForm">
                        <form action="{{ route('contracts.milestones.store', $contract) }}" method="POST">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <input type="text" name="title" class="form-control" placeholder="Milestone Title" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="amount" class="form-control" placeholder="Amount" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="date" name="due_date" class="form-control">
                                </div>
                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection