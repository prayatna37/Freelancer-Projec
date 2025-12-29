@extends('layouts.app')

@section('title', 'Pending Verifications')

@section('content')
    <div class="container">
        <h2 class="mb-4"><i class="bi bi-shield-check"></i> Pending Verifications</h2>

        @if($verifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Freelancer</th>
                            <th>Email</th>
                            <th>Document Type</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($verifications as $verification)
                            <tr>
                                <td>{{ $verification->user->name }}</td>
                                <td>{{ $verification->user->email }}</td>
                                <td>{{ $verification->doc_type }}</td>
                                <td>{{ $verification->updated_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('admin.verifications.show', $verification) }}" class="btn btn-sm btn-primary">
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
                <i class="bi bi-info-circle"></i> No pending verifications at this time.
            </div>
        @endif
    </div>
@endsection