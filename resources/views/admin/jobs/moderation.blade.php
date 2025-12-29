@extends('layouts.app')

@section('title', 'Job Moderation Queue')

@section('content')
    <div class="container">
        <h2 class="mb-4"><i class="bi bi-shield-check"></i> Job Moderation Queue</h2>

        @if($jobs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Client</th>
                            <th>Category</th>
                            <th>Budget</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jobs as $job)
                            <tr>
                                <td>{{ $job->title }}</td>
                                <td>{{ $job->client->name }}</td>
                                <td>{{ $job->category }}</td>
                                <td>
                                    @if($job->budget_type === 'fixed')
                                        ${{ number_format($job->budget_min, 2) }} - ${{ number_format($job->budget_max, 2) }}
                                    @else
                                        ${{ number_format($job->budget_min, 2) }}/hr
                                    @endif
                                </td>
                                <td>{{ $job->created_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('admin.jobs.review', $job) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Review
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No jobs pending moderation at this time.
            </div>
        @endif
    </div>
@endsection