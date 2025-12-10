@extends('layouts.app')

@section('title', 'Hospital Appointments')
@section('page-title', 'Appointment Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hospital.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Appointments</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check me-2"></i> Appointment Management
                        </h5>
                        <div class="btn-group">
                            <a href="{{ route('hospital.appointments.pending') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-clock me-1"></i> Pending
                            </a>
                            <a href="{{ route('hospital.appointments.approved') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-check me-1"></i> Approved
                            </a>
                            <a href="{{ route('hospital.appointments.today') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-calendar-day me-1"></i> Today
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-primary">Total</h5>
                                    <h3>{{ $appointments->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-warning">Pending</h5>
                                    <h3>{{ $appointments->where('status', 'pending')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-success">Approved</h5>
                                    <h3>{{ $appointments->where('status', 'approved')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-info">Today</h5>
                                    <h3>{{ $appointments->where('appointment_date', today())->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('hospital.appointments') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Type</label>
                                    <select name="appointment_type" class="form-select">
                                        <option value="">All Types</option>
                                        <option value="test" {{ request('appointment_type') == 'test' ? 'selected' : '' }}>Test</option>
                                        <option value="vaccination" {{ request('appointment_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">From Date</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">To Date</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i> Apply Filter
                                    </button>
                                    <a href="{{ route('hospital.appointments') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i> Clear Filter
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Appointments Table -->
                    @if($appointments->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">No Appointments Found</h4>
                            <p class="text-muted">No appointments match your filter criteria.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Patient</th>
                                        <th>Type</th>
                                        <th>Date & Time</th>
                                        <th>Vaccine</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appointments as $appointment)
                                    <tr>
                                        <td>#{{ str_pad($appointment->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <a href="{{ route('hospital.patients.show', $appointment->patient) }}">
                                                {{ $appointment->patient->name ?? 'N/A' }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $appointment->patient->phone ?? 'No phone' }}</small>
                                        </td>
                                        <td>
                                            @if($appointment->appointment_type == 'test')
                                                <span class="badge bg-info px-3 py-2">
                                                    <i class="fas fa-virus me-1"></i> Test
                                                </span>
                                            @else
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="fas fa-syringe me-1"></i> Vaccination
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $appointment->appointment_date->format('d M, Y') }}
                                            <br>
                                            <small class="text-muted">{{ date('h:i A', strtotime($appointment->appointment_time)) }}</small>
                                        </td>
                                        <td>
                                            @if($appointment->vaccine)
                                                {{ $appointment->vaccine->name }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($appointment->status == 'pending')
                                                <span class="badge bg-warning px-3 py-2">
                                                    <i class="fas fa-clock me-1"></i> Pending
                                                </span>
                                            @elseif($appointment->status == 'approved')
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="fas fa-check me-1"></i> Approved
                                                </span>
                                            @elseif($appointment->status == 'rejected')
                                                <span class="badge bg-danger px-3 py-2">
                                                    <i class="fas fa-times me-1"></i> Rejected
                                                </span>
                                            @elseif($appointment->status == 'completed')
                                                <span class="badge bg-info px-3 py-2">
                                                    <i class="fas fa-check-circle me-1"></i> Completed
                                                </span>
                                            @elseif($appointment->status == 'cancelled')
                                                <span class="badge bg-secondary px-3 py-2">
                                                    <i class="fas fa-ban me-1"></i> Cancelled
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                                                   class="btn btn-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($appointment->status == 'pending')
                                                    <form action="{{ route('hospital.appointments.approve', $appointment) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Approve this appointment?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('hospital.appointments.reject', $appointment) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Reject this appointment?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger" title="Reject">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                @if($appointment->appointment_type == 'test' && in_array($appointment->status, ['approved', 'completed']))
                                                    <a href="{{ route('hospital.test-results.create', $appointment) }}" 
                                                       class="btn btn-info" title="Add Test Result">
                                                        <i class="fas fa-file-medical"></i>
                                                    </a>
                                                @endif
                                                
                                                @if($appointment->appointment_type == 'vaccination' && in_array($appointment->status, ['approved', 'completed']))
                                                    <a href="{{ route('hospital.vaccinations.create', $appointment) }}" 
                                                       class="btn btn-warning" title="Record Vaccination">
                                                        <i class="fas fa-syringe"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $appointments->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set default dates for filter
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        
        // Set date_to to today if empty
        const dateTo = document.querySelector('input[name="date_to"]');
        if (dateTo && !dateTo.value) {
            dateTo.value = today;
        }
        
        // Set date_from to 30 days ago if empty
        const dateFrom = document.querySelector('input[name="date_from"]');
        if (dateFrom && !dateFrom.value) {
            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
            dateFrom.value = thirtyDaysAgo.toISOString().split('T')[0];
        }
    });
</script>
@endpush