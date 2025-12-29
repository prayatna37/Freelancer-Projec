@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="container">
        <!-- Hero Section -->
        <div class="row align-items-center min-vh-75 py-5">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4">
                    Find the Perfect <span class="text-primary">Freelancer</span>
                </h1>
                <p class="lead mb-4">
                    Connect with talented freelancers or find your next project.
                    Our platform makes it easy to collaborate and get work done.
                </p>
                <div class="d-flex gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-plus"></i> Get Started
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-speedometer2"></i> Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400/0d6efd/ffffff?text=Freelance+Marketplace"
                    alt="Freelance Marketplace" class="img-fluid rounded shadow">
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mt-5 py-5">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold">Why Choose Us?</h2>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">For Clients</h5>
                        <p class="card-text">
                            Post projects and hire skilled freelancers to bring your ideas to life.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-briefcase-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">For Freelancers</h5>
                        <p class="card-text">
                            Find exciting projects that match your skills and grow your career.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-check-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">Secure Platform</h5>
                        <p class="card-text">
                            Role-based access control ensures your data and projects are protected.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection