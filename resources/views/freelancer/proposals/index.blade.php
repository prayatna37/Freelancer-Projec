@extends('layouts.app')

@section('title', 'My Proposals')

@section('content')
    <div class="container">
        <h2 class="mb-4"><i class="bi bi-send"></i> My Proposals</h2>

        @if($proposals->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Job Title</th>
                            <th>Client</th>
                            <th>Proposed Price</th>
                            <th>Timeline</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposals as $proposal)
                            <tr>
                                <td>
                                    <a href="{{ route('jobs.show', $proposal->job) }}" class="text-decoration-none">
                                        {{ $proposal->job->title }}
                                    </a>
                                </td>
                                <td>{{ $proposal->job->client->name }}</td>
                                <td>${{ number_format($proposal->proposed_price, 2) }}</td>
                                <td>{{ $proposal->proposed_timeline }}</td>
                                <td>
                                    <span class="badge bg-{{ $proposal->getStatusBadgeColor() }}">
                                        {{ ucfirst($proposal->status) }}
                                    </span>
                                </td>
                                <td>{{ $proposal->created_at->diffForHumans() }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('freelancer.proposals.show', $proposal) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>

                                        @if(in_array($proposal->status, ['submitted', 'shortlisted']))
                                            <form action="{{ route('freelancer.proposals.destroy', $proposal) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to withdraw this proposal?')">
                                                    <i class="bi bi-x-circle"></i> Withdraw
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> You haven't submitted any proposals yet.
                <a href="{{ route('jobs.index') }}" class="alert-link">Browse jobs</a> to get started.
            </div>
        @endif
    </div>
@endsection