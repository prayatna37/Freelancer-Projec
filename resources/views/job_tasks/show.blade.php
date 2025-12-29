@extends('layouts.app')

@section('title', $job->title)

@section('content')
<div class="container">
    <div class="row">
        <!-- Job Details -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2 class="card-title mb-0">{{ $job->title }}</h2>
                        <span class="badge bg-{{ $job->getStateBadgeColor() }} fs-6">
                            {{ str_replace('_', ' ', $job->state) }}
                        </span>
                    </div>

                    <div class="mb-4 text-muted">
                        <i class="bi bi-tag"></i> {{ $job->category }} &nbsp;|&nbsp;
                        <i class="bi bi-clock"></i> Posted {{ $job->published_at ? $job->published_at->diffForHumans() : 'Not published' }}
                    </div>

                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="card-text" style="white-space: pre-line">{{ $job->description }}</p>
                    </div>

                    <div class="mb-4">
                        <h5>Required Skills</h5>
                        @if($job->required_skills && count($job->required_skills) > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($job->required_skills as $skill)
                                    <span class="badge bg-light text-dark border">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No specific skills listed.</p>
                        @endif
                    </div>

                    @if($job->attachments->count() > 0)
                        <div class="mb-4">
                            <h5>Attachments</h5>
                            <ul class="list-group list-group-flush">
                                @foreach($job->attachments as $attachment)
                                    <li class="list-group-item px-0">
                                        <i class="bi bi-paperclip"></i>
                                        <a href="{{ $attachment->url }}" target="_blank" class="text-decoration-none">
                                            {{ $attachment->original_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Proposal Form (Freelancers Only) -->
            @auth
                @if(auth()->user()->role === 'freelancer')
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">Submit a Proposal</h4>
                        </div>
                        <div class="card-body">
                            @if(\App\Models\Proposal::where('job_id', $job->id)->where('freelancer_id', auth()->id())->exists())
                                <div class="alert alert-info">
                                    <i class="bi bi-check-circle"></i> You have already submitted a proposal for this job.
                                    <a href="{{ route('freelancer.proposals.index') }}" class="alert-link">View your proposals</a>
                                </div>
                            @elseif(!$job->isOpen())
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> This job is no longer accepting proposals.
                                </div>
                            @elseif(!auth()->user()->hasCompleteProfile())
                                <div class="alert alert-warning">
                                    <i class="bi bi-person-exclamation"></i> Please complete your profile before submitting proposals.
                                    <ul class="mb-0 mt-2">
                                        @php $profile = auth()->user()->freelancerProfile; @endphp
                                        @if(!$profile || !$profile->bio) <li>Add a Bio</li> @endif
                                        @if(!$profile || !$profile->hourly_rate) <li>Set your Hourly Rate</li> @endif
                                        @if(!$profile || $profile->skills->count() == 0) <li>Add at least one Skill</li> @endif
                                    </ul>
                                    <a href="{{ route('freelancer.profile.edit') }}" class="btn btn-primary mt-3">Complete Profile</a>
                                </div>
                            @else
                                <form action="{{ route('freelancer.jobs.proposals.store', $job) }}" method="POST">
                                    @csrf
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Your Bid Price ($)</label>
                                            <input type="number" step="0.01" class="form-control" name="proposed_price" 
                                                   value="{{ old('proposed_price') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Estimated Timeline</label>
                                            <input type="text" class="form-control" name="proposed_timeline" 
                                                   placeholder="e.g. 2 weeks" value="{{ old('proposed_timeline') }}" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Cover Letter</label>
                                        <textarea class="form-control" name="cover_letter" rows="5" 
                                                  placeholder="Explain why you're the best fit for this job..." required>{{ old('cover_letter') }}</textarea>
                                        <div class="form-text">Minimum 50 characters.</div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send"></i> Submit Proposal
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            @endauth
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Client Info</h5>
                    <p class="mb-1"><strong>{{ $job->client->name }}</strong></p>
                    <p class="text-muted small">
                        Member since {{ $job->client->created_at->format('M Y') }}
                    </p>
                    @if($job->client->clientProfile)
                        <hr>
                        <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $job->client->clientProfile->address ?? 'Location not specified' }}</p>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Budget</h5>
                    <div class="h3 text-success mb-0">
                        @if($job->budget_type === 'fixed')
                            ${{ number_format($job->budget_min) }} - ${{ number_format($job->budget_max) }}
                        @else
                            ${{ number_format($job->budget_min) }} <small class="text-muted fs-6">/hr</small>
                        @endif
                    </div>
                    <p class="text-muted small">{{ ucfirst($job->budget_type) }} Price</p>
                    
                    <hr>
                    
                    <h6 class="card-subtitle mb-2 text-muted">Timeline</h6>
                    <p>{{ $job->timeline }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
