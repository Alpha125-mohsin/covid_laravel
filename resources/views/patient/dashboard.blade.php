@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt me-2"></i> Patient Dashboard</h2>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
    </div>
</div>

@php
    $userId = Auth::id();
    
    // Use query builder instead of collection for statistics
    $totalAppointments = App\Models\Appointment::where('patient_id', $userId)->count();
    $upcomingCount = App\Models\Appointment::where('patient_id', $userId)
        ->where('status', 'approved')
        ->where('appointment_date', '>=', date('Y-m-d'))
        ->count();
    $testsTaken = App\Models\Appointment::where('patient_id', $userId)
        ->where('type', 'test')
        ->where('status', 'completed')
        ->count();
    $vaccinationsTaken = App\Models\Appointment::where('patient_id', $userId)
        ->where('type', 'vaccination')
        ->where('status', 'completed')
        ->count();
    
    $stats = [
        'total_appointments' => $totalAppointments,
        'upcoming_appointments' => $upcomingCount,
        'tests_taken' => $testsTaken,
        'vaccinations_taken' => $vaccinationsTaken
    ];
    
    // Get upcoming appointments
    $upcomingAppointments = App\Models\Appointment::with(['hospital', 'vaccine'])
        ->where('patient_id', $userId)
        ->where('status', 'approved')
        ->where('appointment_date', '>=', date('Y-m-d'))
        ->orderBy('appointment_date')
        ->limit(5)
        ->get();
@endphp

<div class="row mb-4">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Total Appointments</h5>
                        <h2 class="mb-0">{{ $stats['total_appointments'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-3x text-primary"></i>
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
                        <h5 class="card-title text-muted">Upcoming</h5>
                        <h2 class="mb-0">{{ $stats['upcoming_appointments'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-3x text-success"></i>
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
                        <h5 class="card-title text-muted">Tests Taken</h5>
                        <h2 class="mb-0">{{ $stats['tests_taken'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-vial fa-3x text-info"></i>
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
                        <h5 class="card-title text-muted">Vaccinations</h5>
                        <h2 class="mb-0">{{ $stats['vaccinations_taken'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-syringe fa-3x text-warning"></i>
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
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Upcoming Appointments</h5>
            </div>
            <div class="card-body">
                @if($upcomingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Hospital</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appointment)
                            <tr>
                                <td>{{ $appointment->hospital->hospital_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $appointment->type == 'test' ? 'info' : 'success' }}">
                                        {{ ucfirst($appointment->type) }}
                                    </span>
                                </td>
                                <td>{{ $appointment->appointment_date->format('d M Y') }}</td>
                                <td>{{ $appointment->appointment_time }}</td>
                                <td>
                                    @php
                                        $statusClass = '';
                                        switch($appointment->status) {
                                            case 'pending': $statusClass = 'warning'; break;
                                            case 'approved': $statusClass = 'success'; break;
                                            case 'rejected': $statusClass = 'danger'; break;
                                            case 'completed': $statusClass = 'info'; break;
                                            case 'cancelled': $statusClass = 'secondary'; break;
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmCancel('{{ $appointment->id }}')">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                    <form id="cancel-form-{{ $appointment->id }}" 
                                          action="{{ route('patient.appointments.cancel', $appointment->id) }}" 
                                          method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No upcoming appointments.</p>
                    <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i> Find Hospitals
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i> Find Hospitals
                    </a>
                    <a href="{{ route('patient.appointments') }}" class="btn btn-success">
                        <i class="fas fa-calendar-alt me-2"></i> My Appointments
                    </a>
                    <a href="{{ route('patient.test-results') }}" class="btn btn-info">
                        <i class="fas fa-file-medical-alt me-2"></i> Test Results
                    </a>
                    <a href="{{ route('patient.vaccination-records') }}" class="btn btn-warning">
                        <i class="fas fa-certificate me-2"></i> Vaccination Records
                    </a>
                    <a href="{{ route('patient.profile') }}" class="btn btn-secondary">
                        <i class="fas fa-user me-2"></i> My Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmCancel(appointmentId) {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        document.getElementById('cancel-form-' + appointmentId).submit();
    }
}
</script>
@endsection