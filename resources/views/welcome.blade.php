@extends('layouts.app')

@section('title', 'Welcome - COVID Care System')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="text-center py-5">
        <h1 class="display-4 fw-bold mb-3" style="color: #667eea;">
            <i class="fas fa-shield-virus"></i> COVID Care System
        </h1>
        <p class="lead mb-4">Online COVID Test & Vaccination Booking Platform</p>
        
        <div class="row justify-content-center mt-5">
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-user fa-3x text-primary mb-3"></i>
                        <h4>For Patients</h4>
                        <p class="text-muted">Book tests, get vaccinated, view results</p>
                        <a href="{{ route('register', 'patient') }}" class="btn btn-primary w-100">Register as Patient</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-hospital fa-3x text-success mb-3"></i>
                        <h4>For Hospitals</h4>
                        <p class="text-muted">Manage appointments, update records</p>
                        <a href="{{ route('register', 'hospital') }}" class="btn btn-success w-100">Register as Hospital</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-sign-in-alt fa-3x text-warning mb-3"></i>
                        <h4>Login</h4>
                        <p class="text-muted">Access your dashboard</p>
                        <a href="{{ route('login') }}" class="btn btn-warning w-100">Login to System</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="row mt-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-star me-2"></i> Key Features</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Online appointment booking</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Hospital search and selection</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Real-time appointment tracking</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Digital test results</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Vaccination certificates</li>
                        <li><i class="fas fa-check text-success me-2"></i> Admin dashboard for hospitals</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i> How It Works</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3 text-center">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">1</span>
                            </div>
                            <p class="mt-2 mb-0">Register</p>
                        </div>
                        <div class="col-6 mb-3 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">2</span>
                            </div>
                            <p class="mt-2 mb-0">Book</p>
                        </div>
                        <div class="col-6 mb-3 text-center">
                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">3</span>
                            </div>
                            <p class="mt-2 mb-0">Visit</p>
                        </div>
                        <div class="col-6 mb-3 text-center">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">4</span>
                            </div>
                            <p class="mt-2 mb-0">Results</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact -->
    <div class="card mt-4">
        <div class="card-body text-center">
            <h5 class="mb-3">Need Help?</h5>
            <p class="mb-0">
                <i class="fas fa-phone text-primary me-2"></i> +1 (800) 123-4567 | 
                <i class="fas fa-envelope text-success ms-3 me-2"></i> support@covidcare.com
            </p>
        </div>
    </div>
</div>
@endsection