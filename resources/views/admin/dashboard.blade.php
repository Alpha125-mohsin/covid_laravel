@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="row mb-4">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Total Patients</h5>
                        <h2 class="mb-0">{{ $stats['total_patients'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Approved Hospitals</h5>
                        <h2 class="mb-0">{{ $stats['total_hospitals'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-hospital fa-3x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Total Appointments</h5>
                        <h2 class="mb-0">{{ $stats['total_appointments'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-3x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Pending Hospitals</h5>
                        <h2 class="mb-0">{{ $stats['pending_hospitals'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-3x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Appointments</h5>
            </div>
            <div class="card-body">
                @if($recentAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Hospital</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $appointment)
                            <tr>
                                <td>{{ $appointment->patient->name }}</td>
                                <td>{{ $appointment->hospital->hospital_name }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($appointment->type) }}</span>
                                </td>
                                <td>{{ $appointment->appointment_date->format('d M Y') }}</td>
                                <td>
                                    @php
                                        $statusClass = '';
                                        switch($appointment->status) {
                                            case 'pending': $statusClass = 'warning'; break;
                                            case 'approved': $statusClass = 'success'; break;
                                            case 'rejected': $statusClass = 'danger'; break;
                                            case 'completed': $statusClass = 'info'; break;
                                            case 'cancelled': $statusClass = 'secondary'; break;
                                            default: $statusClass = 'secondary';
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No appointments yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Quick Stats</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Today's Appointments
                        <span class="badge bg-primary rounded-pill">{{ $stats['today_appointments'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Vaccinated Patients
                        <span class="badge bg-success rounded-pill">{{ $stats['vaccinated_patients'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Positive Cases
                        <span class="badge bg-danger rounded-pill">{{ $stats['positive_cases'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Available Vaccines
                        <span class="badge bg-info rounded-pill">{{ $stats['available_vaccines'] }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.hospitals') }}" class="btn btn-outline-primary">
                        <i class="fas fa-hospital"></i> Manage Hospitals
                    </a>
                    <a href="{{ route('admin.vaccines') }}" class="btn btn-outline-success">
                        <i class="fas fa-syringe"></i> Manage Vaccines
                    </a>
                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar"></i> Generate Reports
                    </a>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-outline-warning">
                        <i class="fas fa-calendar-alt"></i> View All Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection