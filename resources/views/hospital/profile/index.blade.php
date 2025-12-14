@extends('layouts.app')

@section('title', 'Hospital Profile')

@section('content')
<div class="container mt-4">
    <!-- Hospital Info Card -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-hospital me-2"></i>{{ $hospital->hospital_name }}</h4>
            <a href="{{ route('hospital.profile.edit') }}" class="btn btn-light btn-sm">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Address:</strong> {{ $hospital->address }}</p>
                    <p><strong>City:</strong> {{ $hospital->city }}</p>
                    <p><strong>State:</strong> {{ $hospital->state }}</p>
                    <p><strong>Zip Code:</strong> {{ $hospital->zip ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Phone:</strong> {{ $hospital->contact_phone }}</p>
                    <p><strong>Email:</strong> {{ $hospital->email ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $hospital->status == 'approved' ? 'success' : ($hospital->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($hospital->status) }}
                        </span>
                    </p>
                    <p><strong>Created At:</strong> {{ $hospital->created_at->format('d M Y') }}</p>
                </div>
            </div>
            <hr>
            <h5 class="mt-3">About Hospital</h5>
            <p>{{ $hospital->description ?? 'No description available.' }}</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="fas fa-user-injured fa-2x text-primary mb-2"></i>
                    <h4>{{ $stats['total_patients'] ?? 0 }}</h4>
                    <p class="mb-0">Total Patients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
                    <h4>{{ $stats['total_appointments'] ?? 0 }}</h4>
                    <p class="mb-0">Total Appointments</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="fas fa-syringe fa-2x text-success mb-2"></i>
                    <h4>{{ $stats['vaccination_appointments'] ?? 0 }}</h4>
                    <p class="mb-0">Vaccinations</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="fas fa-virus fa-2x text-info mb-2"></i>
                    <h4>{{ $stats['test_appointments'] ?? 0 }}</h4>
                    <p class="mb-0">Tests Conducted</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-header h4 {
        font-weight: 600;
    }
    .card-body p {
        margin-bottom: 0.5rem;
    }
    .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }
</style>
@endpush
