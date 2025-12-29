@extends('layouts.app')

@section('title', 'My Portfolios')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-folder"></i> My Portfolios</h2>
            <a href="{{ route('portfolios.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Portfolio
            </a>
        </div>

        @if($portfolios->count() > 0)
            <div class="row">
                @foreach($portfolios as $portfolio)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $portfolio->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($portfolio->description, 100) }}</p>

                                @if($portfolio->link)
                                    <p class="mb-2">
                                        <i class="bi bi-link-45deg"></i>
                                        <a href="{{ $portfolio->link }}" target="_blank" class="text-decoration-none">View Project</a>
                                    </p>
                                @endif

                                @if($portfolio->attachment_path)
                                    <p class="mb-2">
                                        <i class="bi bi-paperclip"></i>
                                        <a href="{{ Storage::url($portfolio->attachment_path) }}" target="_blank">View Attachment</a>
                                    </p>
                                @endif

                                <small class="text-muted">Added {{ $portfolio->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('portfolios.edit', $portfolio) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('portfolios.destroy', $portfolio) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> You haven't added any portfolio items yet.
                <a href="{{ route('portfolios.create') }}" class="alert-link">Add your first portfolio item</a>
            </div>
        @endif
    </div>
@endsection