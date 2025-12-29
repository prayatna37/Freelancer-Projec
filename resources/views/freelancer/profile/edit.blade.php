@extends('layouts.app')

@section('title', 'Edit Freelancer Profile')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-person-badge"></i> Edit Freelancer Profile</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('freelancer.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio"
                                    rows="5"
                                    placeholder="Tell clients about yourself...">{{ old('bio', $profile->bio) }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="hourly_rate" class="form-label">Hourly Rate ($)</label>
                                    <input type="number" step="0.01"
                                        class="form-control @error('hourly_rate') is-invalid @enderror" id="hourly_rate"
                                        name="hourly_rate" value="{{ old('hourly_rate', $profile->hourly_rate) }}"
                                        placeholder="50.00">
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror"
                                        id="location" name="location" value="{{ old('location', $profile->location) }}"
                                        placeholder="City, Country">
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Skills</label>
                                <select class="form-select" name="skills[]" multiple size="10">
                                    @foreach($skills as $skill)
                                        <option value="{{ $skill->id }}" {{ in_array($skill->id, $selectedSkills) ? 'selected' : '' }}>
                                            {{ $skill->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl/Cmd to select multiple skills</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Save Profile
                                </button>
                                <a href="{{ route('freelancer.profile.show') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>

                        <hr class="my-4">

                        <h5 class="mb-3">KYC Verification</h5>
                        @if($profile->isVerified())
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill"></i> Your profile is verified!
                            </div>
                        @elseif($profile->isRejected())
                            <div class="alert alert-danger">
                                <i class="bi bi-x-circle-fill"></i> Verification rejected: {{ $profile->verification_reason }}
                            </div>
                        @endif

                        <form action="{{ route('freelancer.verification.submit') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="doc_type" class="form-label">Document Type</label>
                                    <select class="form-select @error('doc_type') is-invalid @enderror" id="doc_type"
                                        name="doc_type" required>
                                        <option value="">Select...</option>
                                        <option value="ID Card">ID Card</option>
                                        <option value="Passport">Passport</option>
                                        <option value="Driver License">Driver License</option>
                                    </select>
                                    @error('doc_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="doc_number" class="form-label">Document Number</label>
                                    <input type="text" class="form-control @error('doc_number') is-invalid @enderror"
                                        id="doc_number" name="doc_number" required>
                                    @error('doc_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="doc_attachment" class="form-label">Upload Document</label>
                                    <input type="file" class="form-control @error('doc_attachment') is-invalid @enderror"
                                        id="doc_attachment" name="doc_attachment" accept=".pdf,.jpg,.jpeg,.png" required>
                                    @error('doc_attachment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Submit for Verification
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection