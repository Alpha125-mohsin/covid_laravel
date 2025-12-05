@extends('layouts.app')

@section('title', 'My Appointments - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-calendar-alt me-2"></i> My Appointments</h2>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Book New Appointment
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($appointments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hospital</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $appointment->hospital->hospital_name }}</strong><br>
                            <small class="text-muted">{{ $appointment->hospital->city }}</small>
                        </td>
                        <td>
                            @if($appointment->type == 'test')
                                <span class="badge bg-info">
                                    <i class="fas fa-vial me-1"></i> COVID Test
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="fas fa-syringe me-1"></i> Vaccination
                                </span>
                                @if($appointment->vaccine)
                                <br><small>{{ $appointment->vaccine->name }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{ $appointment->appointment_date->format('d M Y') }}<br>
                            <small class="text-muted">{{ $appointment->appointment_date->diffForHumans() }}</small>
                        </td>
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
                            <div class="btn-group btn-group-sm">
                                @if($appointment->status == 'pending' || $appointment->status == 'approved')
                                <form action="{{ route('patient.appointments.cancel', $appointment->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger" 
                                            onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                                @endif
                                
                                @if($appointment->status == 'completed')
                                    @if($appointment->type == 'test' && $appointment->testResult)
                                    <a href="#" class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-file-medical-alt"></i> View Result
                                    </a>
                                    @elseif($appointment->type == 'vaccination' && $appointment->vaccinationRecord)
                                    <a href="#" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-certificate"></i> Certificate
                                    </a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($appointments->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $appointments->links() }}
        </div>
        @endif
        
        @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <h4>No Appointments Found</h4>
            <p class="text-muted">You haven't booked any appointments yet.</p>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i> Find Hospitals
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Appointment Status Legend -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Appointment Status Guide</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-6 mb-2">
                <span class="badge bg-warning">Pending</span>
                <small class="text-muted">Waiting for hospital approval</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <span class="badge bg-success">Approved</span>
                <small class="text-muted">Confirmed by hospital</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <span class="badge bg-danger">Rejected</span>
                <small class="text-muted">Not approved by hospital</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <span class="badge bg-info">Completed</span>
                <small class="text-muted">Service completed</small>
            </div>
        </div>
    </div>
</div>
@endsection