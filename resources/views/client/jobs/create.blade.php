@extends('layouts.app')

@section('title', 'Post a Job')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Post a New Job</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('client.jobs.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <h5 class="mb-3">Basic Information</h5>

                            <div class="mb-4">
                                <label for="title" class="form-label">Job Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                    name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category"
                                    name="category" required>
                                    <option value="">Select category...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                            {{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description * (min 50 characters)</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                    name="description" rows="6" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>
                            <h5 class="mb-3">Requirements</h5>

                            <div class="mb-4">
                                <label class="form-label">Required Skills</label>
                                <select class="form-select" name="required_skills[]" multiple size="8">
                                    @foreach($skills as $skill)
                                        <option value="{{ $skill->name }}">{{ $skill->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                            </div>

                            <div class="mb-4">
                                <label for="timeline" class="form-label">Timeline</label>
                                <input type="text" class="form-control @error('timeline') is-invalid @enderror"
                                    id="timeline" name="timeline" value="{{ old('timeline') }}"
                                    placeholder="e.g., 2 weeks, 1 month">
                                @error('timeline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>
                            <h5 class="mb-3">Budget</h5>

                            <div class="mb-4">
                                <label class="form-label">Budget Type *</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="budget_type" id="fixed"
                                            value="fixed" {{ old('budget_type') == 'fixed' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="fixed">Fixed Price</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="budget_type" id="hourly"
                                            value="hourly" {{ old('budget_type') == 'hourly' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="hourly">Hourly Rate</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="budget_min" class="form-label">Minimum Budget ($)</label>
                                    <input type="number" step="0.01"
                                        class="form-control @error('budget_min') is-invalid @enderror" id="budget_min"
                                        name="budget_min" value="{{ old('budget_min') }}">
                                    @error('budget_min')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="budget_max" class="form-label">Maximum Budget ($)</label>
                                    <input type="number" step="0.01"
                                        class="form-control @error('budget_max') is-invalid @enderror" id="budget_max"
                                        name="budget_max" value="{{ old('budget_max') }}">
                                    @error('budget_max')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr>
                            <h5 class="mb-3">Attachments (Optional)</h5>

                            <div class="mb-4">
                                <input type="file" class="form-control" name="attachments[]" multiple
                                    accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <small class="text-muted">Max 10MB per file. Allowed: PDF, DOC, JPG, PNG</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Save as Draft
                                </button>
                                <a href="{{ route('client.jobs.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection