@extends('layouts.app')

@section('title', 'Hospital Dashboard')
@section('page-title', 'Hospital Dashboard - ' . $hospital->hospital_name)

@section('content')

<!-- Hospital Info -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card p-3 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h3 class="mb-1">{{ $hospital->hospital_name }}</h3>
                <p class="mb-0 text-muted"><i class="fas fa-map-marker-alt"></i> {{ $hospital->address }}, {{ $hospital->city }}</p>
                <p class="mb-0 text-muted"><i class="fas fa-phone"></i> {{ $hospital->contact_phone }}</p>
            </div>
            <div>
                <span class="badge bg-{{ $hospital->status == 'approved' ? 'success' : ($hospital->status == 'pending' ? 'warning' : 'danger') }} p-2 fs-6">
                    {{ ucfirst($hospital->status) }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card-1 text-white p-3">
            <h6>Total Appointments</h6>
            <h2>{{ $stats['total_appointments'] ?? 0 }}</h2>
            <i class="fas fa-calendar-check fa-2x position-absolute top-0 end-0 m-3 opacity-25"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-2 text-white p-3">
            <h6>Pending Requests</h6>
            <h2>{{ $stats['pending_appointments'] ?? 0 }}</h2>
            <i class="fas fa-clock fa-2x position-absolute top-0 end-0 m-3 opacity-25"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-3 text-white p-3">
            <h6>Today's Appointments</h6>
            <h2>{{ $stats['today_appointments'] ?? 0 }}</h2>
            <i class="fas fa-calendar-day fa-2x position-absolute top-0 end-0 m-3 opacity-25"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-4 text-white p-3">
            <h6>Total Patients</h6>
            <h2>{{ $stats['total_patients'] ?? 0 }}</h2>
            <i class="fas fa-users fa-2x position-absolute top-0 end-0 m-3 opacity-25"></i>
        </div>
    </div>
</div>

<!-- Today's Appointments Table -->
<div class="row mb-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Today's Appointments <span class="badge bg-primary">{{ $todayAppointments->count() }}</span></h5>
                <a href="{{ route('hospital.appointments.today') }}" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                @if($todayAppointments->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No appointments today.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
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
                                    <td>{{ date('h:i A', strtotime($appointment->appointment_time)) }}</td>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>
                                        <span class="badge {{ $appointment->type === 'test' ? 'bg-info' : 'bg-success' }}">
                                            {{ ucfirst($appointment->type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status == 'approved' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('hospital.appointments.show', $appointment) }}" class="btn btn-sm btn-primary">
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
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h5>Pending Approval <span class="badge bg-warning">{{ $pendingAppointments->count() }}</span></h5>
            </div>
            <div class="card-body p-0">
                @if($pendingAppointments->isEmpty())
                    <p class="text-muted text-center py-3">No pending appointments.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($pendingAppointments as $appointment)
                        <a href="{{ route('hospital.appointments.show', $appointment) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $appointment->patient->name }}</h6>
                                <small class="text-muted">
                                    {{ ucfirst($appointment->type) }} - {{ date('h:i A', strtotime($appointment->appointment_time)) }}
                                </small>
                            </div>
                            <span class="badge bg-{{ $appointment->type === 'test' ? 'info' : 'success' }}">{{ ucfirst($appointment->type) }}</span>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card p-3">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('hospital.appointments.pending') }}" class="btn btn-warning btn-lg w-100 py-3 rounded shadow-sm">
                        <i class="fas fa-clock fa-2x mb-2"></i><br>Pending Requests
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('hospital.patients') }}" class="btn btn-info btn-lg w-100 py-3 rounded shadow-sm">
                        <i class="fas fa-users fa-2x mb-2"></i><br>View Patients
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('hospital.vaccines') }}" class="btn btn-success btn-lg w-100 py-3 rounded shadow-sm">
                        <i class="fas fa-syringe fa-2x mb-2"></i><br>Vaccine Stock
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('hospital.profile') }}" class="btn btn-primary btn-lg w-100 py-3 rounded shadow-sm">
                        <i class="fas fa-hospital fa-2x mb-2"></i><br>Hospital Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Stats Cards */
    .stat-card-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; position: relative; padding: 1.5rem; }
    .stat-card-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; position: relative; padding: 1.5rem; }
    .stat-card-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; position: relative; padding: 1.5rem; }
    .stat-card-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 12px; position: relative; padding: 1.5rem; }
    .stat-card-1 h2, .stat-card-2 h2, .stat-card-3 h2, .stat-card-4 h2 { font-weight: 700; }

    /* Quick Action Buttons */
    .btn-lg { font-weight: 600; transition: transform 0.2s; }
    .btn-lg:hover { transform: translateY(-2px); }

    /* List Group */
    .list-group-item { border-radius: 8px; transition: 0.2s; }
    .list-group-item:hover { background-color: rgba(0,123,255,0.05); }

    /* Badges */
    .badge { font-size: 0.85em; padding: 0.35em 0.65em; border-radius: 8px; }
</style>
@endpush
