@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-1 " style="min-height: 170px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Patients</h5>
                        <h2 class="mb-0">{{ $stats['total_patients'] }}</h2>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.patients') }}" class="card-footer text-white text-center py-2">
                View Details <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-2" style="min-height: 170px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Hospitals</h5>
                        <h2 class="mb-0">{{ $stats['total_hospitals'] }}</h2>
                        <small>Pending: {{ $stats['pending_hospitals'] }}</small>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-hospital fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.hospitals') }}" class="card-footer text-white text-center py-2">
                View Details <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-3" style="min-height: 170px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Appointments</h5>
                        <h2 class="mb-0">{{ $stats['total_appointments'] }}</h2>
                        <small>Pending: {{ $stats['pending_appointments'] }}</small>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-calendar-check fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.appointments') }}" class="card-footer text-white text-center py-2">
                View Details <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-4" style="min-height: 170px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title">Today's Appointments</h5>
                        <h2 class="mb-0">{{ $stats['today_appointments'] }}</h2>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-calendar-day fa-3x"></i>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.appointments') }}" class="card-footer text-white text-center py-2">
                View Details <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Appointments -->
    <div class="col-xl-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Recent Appointments
                </h5>
            </div>
            <div class="card-body">
                @if($recentAppointments->isEmpty())
                    <p class="text-muted mb-0">No recent appointments.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Hospital</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->hospital->hospital_name }}</td>
                                    <td>{{ $appointment->appointment_date->format('d M') }}</td>
                                    <td>
                                        @if($appointment->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($appointment->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($appointment->status === 'completed')
                                            <span class="badge bg-info">Completed</span>
                                        @endif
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

    <!-- Pending Hospitals -->
    <div class="col-xl-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i> Pending Hospitals
                    <span class="badge bg-warning ms-2">{{ $recentHospitals->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($recentHospitals->isEmpty())
                    <p class="text-muted mb-0">No pending hospitals.</p>
                @else
                    <div class="list-group">
                        @foreach($recentHospitals as $hospital)
                        <a href="{{ route('admin.hospitals.show', $hospital) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $hospital->hospital_name }}</h6>
                                <small>{{ $hospital->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">{{ $hospital->city }}, {{ $hospital->state }}</p>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.hospitals') }}" class="btn btn-sm btn-primary">
                    View All Hospitals
                </a>
            </div>
        </div>
    </div>
</div>
@endsection