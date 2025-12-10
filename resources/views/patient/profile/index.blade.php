@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Profile</li>
@endsection

@section('page-actions')
    <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary">
        <i class="fas fa-edit me-1"></i> Edit Profile
    </a>
@endsection

@section('content')
<div class="row">
    <!-- Profile Information -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle me-2"></i> Profile Information
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-circle mb-3">
                        <i class="fas fa-user fa-4x text-primary"></i>
                    </div>
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">Patient</p>
                </div>
                
                <div class="profile-info">
                    <div class="info-item mb-3">
                        <strong><i class="fas fa-envelope me-2 text-primary"></i> Email:</strong>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    
                    <div class="info-item mb-3">
                        <strong><i class="fas fa-phone me-2 text-primary"></i> Phone:</strong>
                        <p class="mb-0">{{ $user->phone ?? 'Not provided' }}</p>
                    </div>
                    
                    <div class="info-item mb-3">
                        <strong><i class="fas fa-birthday-cake me-2 text-primary"></i> Date of Birth:</strong>
                        <p class="mb-0">{{ $user->dob ? $user->dob->format('d M, Y') : 'Not provided' }}</p>
                        @if($user->dob)
                            <small class="text-muted">Age: {{ $user->dob->age }} years</small>
                        @endif
                    </div>
                    
                    <div class="info-item mb-3">
                        <strong><i class="fas fa-venus-mars me-2 text-primary"></i> Gender:</strong>
                        <p class="mb-0">{{ ucfirst($user->gender ?? 'Not specified') }}</p>
                    </div>
                    
                    <div class="info-item">
                        <strong><i class="fas fa-map-marker-alt me-2 text-primary"></i> Address:</strong>
                        <p class="mb-0">{{ $user->address ?? 'Not provided' }}</p>
                        <p class="mb-0">{{ $user->city ?? '' }}, {{ $user->state ?? '' }} - {{ $user->pincode ?? '' }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary w-100">
                    <i class="fas fa-edit me-1"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i> My Health Statistics
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-primary">{{ $stats['total_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Total Appointments</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-info">{{ $stats['test_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Test Appointments</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-success">{{ $stats['vaccination_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Vaccination Appointments</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-warning">{{ $stats['pending_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Pending Appointments</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-danger">{{ $stats['test_results'] ?? 0 }}</h2>
                                <p class="mb-0">Test Results</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2 class="text-purple">{{ $stats['vaccination_records'] ?? 0 }}</h2>
                                <p class="mb-0">Vaccination Records</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Recent Activity
                </h5>
            </div>
            <div class="card-body">
                @php
                    $recentAppointments = $user->appointments()
                        ->with('hospital')
                        ->latest()
                        ->take(5)
                        ->get();
                    
                    $recentTestResults = $user->testResults()
                        ->latest('test_date')
                        ->take(3)
                        ->get();
                @endphp
                
                <h6>Recent Appointments</h6>
                @if($recentAppointments->isEmpty())
                    <p class="text-muted">No recent appointments.</p>
                @else
                    <div class="list-group mb-4">
                        @foreach($recentAppointments as $appointment)
                        <a href="{{ route('patient.appointments.show', $appointment) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $appointment->hospital->hospital_name }}</h6>
                                <small>{{ $appointment->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">
                                {{ $appointment->appointment_date->format('d M, Y') }} - 
                                {{ ucfirst($appointment->appointment_type) }}
                            </p>
                            <small class="text-{{ $appointment->status === 'approved' ? 'success' : ($appointment->status === 'pending' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($appointment->status) }}
                            </small>
                        </a>
                        @endforeach
                    </div>
                @endif
                
                <h6>Recent Test Results</h6>
                @if($recentTestResults->isEmpty())
                    <p class="text-muted">No recent test results.</p>
                @else
                    <div class="list-group">
                        @foreach($recentTestResults as $result)
                        <a href="{{ route('patient.test-results.show', $result) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">COVID-19 Test</h6>
                                <small>{{ $result->test_date->format('d M, Y') }}</small>
                            </div>
                            <p class="mb-1">
                                Result: 
                                <span class="badge bg-{{ $result->result === 'positive' ? 'danger' : 'success' }}">
                                    {{ ucfirst($result->result) }}
                                </span>
                            </p>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Account Actions -->
        <div class="card mt-4">
            <div class="card-header bg-gradient-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i> Account Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Warning:</strong> These actions are irreversible. Please proceed with caution.
                </div>
                
                <form action="{{ route('patient.account.delete') }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Delete My Account
                    </button>
                    <small class="text-muted ms-2">This will permanently delete your account and all associated data.</small>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 120px;
        height: 120px;
        background-color: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 3px solid #0d6efd;
    }
    
    .info-item {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 10px;
    }
    
    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    .text-purple {
        color: #6f42c1;
    }
</style>
@endpush