@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-briefcase"></i> My Jobs</h2>
            <a href="{{ route('client.jobs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Post New Job
            </a>
        </div>

        @if($jobs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Budget</th>
                            <th>State</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jobs as $job)
                            <tr>
                                <td>{{ $job->title }}</td>
                                <td>{{ $job->category }}</td>
                                <td>
                                    @if($job->budget_type === 'fixed')
                                        ${{ number_format($job->budget_min, 2) }} - ${{ number_format($job->budget_max, 2) }}
                                    @else
                                        ${{ number_format($job->budget_min, 2) }}/hr
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $job->getStateBadgeColor() }}">
                                        {{ $job->state }}
                                    </span>
                                </td>
                                <td>{{ $job->created_at->diffForHumans() }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('client.jobs.show', $job) }}" class="btn btn-sm btn-info"
                                            title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('client.jobs.proposals', $job) }}"
                                            class="btn btn-sm btn-warning position-relative" title="View Proposals">
                                            <i class="bi bi-people"></i>
                                            @if($job->proposals_count > 0)
                                                <span
                                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                    {{ $job->proposals_count }}
                                                </span>
                                            @endif
                                        </a>
                                        @if($job->isDraft())
                                            <a href="{{ route('client.jobs.edit', $job) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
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
                <i class="bi bi-info-circle"></i> You haven't posted any jobs yet.
                <a href="{{ route('client.jobs.create') }}" class="alert-link">Post your first job</a>
            </div>
        @endif
    </div>
@endsection