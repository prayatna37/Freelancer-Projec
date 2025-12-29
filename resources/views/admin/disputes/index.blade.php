@extends('layouts.app')

@section('title', 'Admin - Disputes')

@section('content')
    <div class="container">
        <h2 class="mb-4">Dispute Management</h2>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Job</th>
                            <th>Opened By</th>
                            <th>Reason</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($disputes as $dispute)
                            <tr>
                                <td>{{ $dispute->id }}</td>
                                <td>{{ $dispute->job->title }}</td>
                                <td>{{ $dispute->opener->name }}</td>
                                <td>{{ Str::limit($dispute->reason, 30) }}</td>
                                <td>{{ $dispute->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.disputes.show', $dispute) }}"
                                        class="btn btn-sm btn-primary">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No open disputes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $disputes->links() }}
        </div>
    </div>
@endsection