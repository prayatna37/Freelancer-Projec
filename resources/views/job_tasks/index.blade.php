@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')
    <div class="container">
        <h2 class="mb-4"><i class="bi bi-briefcase"></i> Browse Jobs</h2>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('jobs.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Search jobs..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="budget_type">
                            <option value="">All Budget Types</option>
                            <option value="fixed" {{ request('budget_type') == 'fixed' ? 'selected' : '' }}>Fixed Price
                            </option>
                            <option value="hourly" {{ request('budget_type') == 'hourly' ? 'selected' : '' }}>Hourly Rate
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($jobs->count() > 0)
            <div class="row">
                @foreach($jobs as $job)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $job->title }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-tag"></i> {{ $job->category }}
                                </p>
                                <p class="card-text">{{ Str::limit($job->description, 120) }}</p>

                                <div class="mb-2">
                                    <strong>Budget:</strong>
                                    @if($job->budget_type === 'fixed')
                                        ${{ number_format($job->budget_min, 2) }} - ${{ number_format($job->budget_max, 2) }}
                                    @else
                                        ${{ number_format($job->budget_min, 2) }}/hr
                                    @endif
                                </div>

                                @if($job->required_skills && count($job->required_skills) > 0)
                                    <div class="mb-2">
                                        @foreach(array_slice($job->required_skills, 0, 3) as $skill)
                                            <span class="badge bg-secondary">{{ $skill }}</span>
                                        @endforeach
                                        @if(count($job->required_skills) > 3)
                                            <span class="badge bg-light text-dark">+{{ count($job->required_skills) - 3 }}</span>
                                        @endif
                                    </div>
                                @endif

                                <small class="text-muted">Posted {{ $job->published_at->diffForHumans() }}</small>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $jobs->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No jobs found matching your criteria.
            </div>
        @endif
    </div>
@endsection