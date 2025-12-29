@extends('layouts.app')

@section('title', 'My Contracts')

@section('content')
    <div class="container">
        <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> My Contracts</h2>

        @if($contracts->count() > 0)
            <div class="row">
                @foreach($contracts as $contract)
                    <div class="col-md-6 mb-4">
                        <div
                            class="card h-100 shadow-sm border-start border-4 border-{{ $contract->isActive() ? 'success' : 'secondary' }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title mb-0">
                                        <a href="{{ route('contracts.show', $contract) }}" class="text-decoration-none">
                                            {{ $contract->title }}
                                        </a>
                                    </h5>
                                    <span class="badge bg-{{ $contract->isActive() ? 'success' : 'secondary' }}">
                                        {{ ucfirst($contract->status) }}
                                    </span>
                                </div>

                                <p class="text-muted small mb-2">
                                    {{ auth()->id() === $contract->client_id ? 'Freelancer: ' . $contract->freelancer->name : 'Client: ' . $contract->client->name }}
                                </p>

                                <div class="mt-3">
                                    <h6>Milestones</h6>
                                    <div class="progress mb-2" style="height: 10px;">
                                        @php
                                            $total = $contract->milestones->count();
                                            $completed = $contract->milestones->where('status', 'approved')->count();
                                            $percent = $total > 0 ? ($completed / $total) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $completed }} of {{ $total }} completed</small>
                                </div>
                            </div>
                            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                <small class="text-muted">Started {{ $contract->started_at->format('M d, Y') }}</small>
                                <a href="{{ route('contracts.show', $contract) }}" class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> You don't have any active contracts yet.
            </div>
        @endif
    </div>
@endsection