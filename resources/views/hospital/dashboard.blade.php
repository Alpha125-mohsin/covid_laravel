@extends('layouts.app')

@section('title', 'Hospital Dashboard')
@section('page-title', 'Hospital Dashboard - ' . $hospital->hospital_name)

@section('content')
<div class="row">
    <!-- Hospital Info -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4>{{ $hospital->hospital_name }}</h4>
                        <p class="mb-1"><i class="fas fa-map-marker-alt"></i> {{ $hospital->address }}, {{ $hospital->city }}, {{ $hospital->state }}</p>
                        <p class="mb-0"><i class="fas fa-phone"></i> {{ $hospital->contact_phone }}</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-{{ $hospital->status == 'approved' ? 'success' : ($hospital->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($hospital->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-1">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Total Appointments</h5>
                        <h2 class="mb-0">{{ $stats['total_appointments'] ?? 0 }}</h2>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-calendar-check fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('hospital.appointments') }}" class="card-footer text-white text-center py-2">
                View All <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-2">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Pending Requests</h5>
                        <h2 class="mb-0">{{ $stats['pending_appointments'] ?? 0 }}</h2>
                        <small>Awaiting approval</small>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-clock fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('hospital.appointments') }}?status=pending" class="card-footer text-white text-center py-2">                View All <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Today's Appointments</h5>
                        <h2 class="mb-0">{{ $stats['today_appointments'] ?? 0 }}</h2>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-calendar-day fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('hospital.appointments') }}?status=pending" class="btn btn-sm btn-warning">
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Total Patients</h5>
                        <h2 class="mb-0">{{ $stats['total_patients'] ?? 0 }}</h2>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('hospital.patients') }}" class="card-footer text-white text-center py-2">
                View Patients <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Appointments -->
    <div class="col-xl-8 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day me-2"></i> Today's Appointments
                        <span class="badge bg-primary ms-2">{{ $todayAppointments->count() }}</span>
                    </h5>
                    <a href="{{ route('hospital.appointments.today') }}" class="btn btn-sm btn-primary">
                </div>
            </div>
            <div class="card-body">
                @if($todayAppointments->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No appointments scheduled for today.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayAppointments as $appointment)
                                <tr>
                                    <td>
                                        {{ date('h:i A', strtotime($appointment->appointment_time)) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('hospital.patients.show', $appointment->patient) }}">
                                            {{ $appointment->patient->name }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($appointment->type === 'test')
                                            <span class="badge bg-info">Test</span>
                                        @else
                                            <span class="badge bg-success">Vaccination</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status == 'approved' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pending Appointments -->
    <div class="col-xl-4 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i> Pending Approval
                        <span class="badge bg-warning ms-2">{{ $pendingAppointments->count() }}</span>
                    </h5>
                    <a href="{{ route('hospital.appointments') }}?status=approved" class="btn btn-sm btn-primary">
                </div>
            </div>
            <div class="card-body">
                @if($pendingAppointments->isEmpty())
                    <p class="text-muted mb-0">No pending appointments.</p>
                @else
                    <div class="list-group">
                        @foreach($pendingAppointments as $appointment)
                        <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $appointment->patient->name }}</h6>
                                <small>{{ date('d M', strtotime($appointment->appointment_date)) }}</small>
                            </div>
                            <p class="mb-1">
                                @if($appointment->type === 'test')
                                    <span class="badge bg-info">Test</span>
                                @else
                                    <span class="badge bg-success">Vaccination</span>
                                @endif
                                - {{ date('h:i A', strtotime($appointment->appointment_time)) }}
                            </p>
                            @if($appointment->reason)
                                <small class="text-muted">{{ Str::limit($appointment->reason, 40) }}</small>
                            @endif
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Additional Stats -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-virus me-2"></i> Test Appointments
                </h6>
            </div>
            <div class="card-body text-center">
                <h2 class="text-info">{{ $stats['test_appointments'] ?? 0 }}</h2>
                <p class="mb-0">Total COVID Tests</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-syringe me-2"></i> Vaccination Appointments
                </h6>
            </div>
            <div class="card-body text-center">
                <h2 class="text-success">{{ $stats['vaccination_appointments'] ?? 0 }}</h2>
                <p class="mb-0">Total Vaccinations</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i> Approved Appointments
                </h6>
            </div>
            <div class="card-body text-center">
                <h2 class="text-purple">{{ $stats['approved_appointments'] ?? 0 }}</h2>
                <p class="mb-0">Approved Appointments</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-bolt me-2"></i> Quick Actions
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <a href="{{ route('hospital.appointments.pending') }}" class="btn btn-warning w-100 py-3">
                    <i class="fas fa-clock fa-2x mb-2"></i><br>
                    Pending Requests
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('hospital.patients') }}" class="btn btn-info w-100 py-3">
                    <i class="fas fa-users fa-2x mb-2"></i><br>
                    View Patients
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('hospital.vaccines') }}" class="btn btn-success w-100 py-3">
                    <i class="fas fa-syringe fa-2x mb-2"></i><br>
                    Vaccine Stock
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('hospital.profile') }}" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-hospital fa-2x mb-2"></i><br>
                    Hospital Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .text-purple {
        color: #6f42c1;
    }
    .stat-card-1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .stat-card-2 {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    .stat-card-3 {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    .stat-card-4 {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }
    .stat-card-1 .card-footer, 
    .stat-card-2 .card-footer, 
    .stat-card-3 .card-footer, 
    .stat-card-4 .card-footer {
        background: rgba(0,0,0,0.1);
        border-top: 1px solid rgba(255,255,255,0.2);
    }
</style>
@endpush