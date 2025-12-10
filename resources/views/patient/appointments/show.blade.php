@extends('layouts.app')

@section('title', 'Appointment Details')
@section('page-title', 'Appointment Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patient.appointments') }}">My Appointments</a></li>
    <li class="breadcrumb-item active">Appointment #{{ $appointment->id }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('patient.appointments') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left"></i> Back to Appointments
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-8">
        <!-- Appointment Details Card -->
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-check me-2"></i> Appointment Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Appointment ID:</strong></p>
                        <p class="text-primary">#{{ $appointment->id }}</p>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Status:</strong></p>
                        <span class="badge {{ $appointment->status_badge_class }} px-3 py-2">
                            {{ $appointment->status_label }}
                        </span>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Appointment Type:</strong></p>
                        <p>
                            @if($appointment->type === 'test')
                                <span class="badge bg-info px-3 py-2">
                                    <i class="fas fa-virus me-1"></i> COVID Test
                                </span>
                            @else
                                <span class="badge bg-success px-3 py-2">
                                    <i class="fas fa-syringe me-1"></i> Vaccination
                                </span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Appointment Date:</strong></p>
                        <p>{{ $appointment->formatted_date }}</p>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Appointment Time:</strong></p>
                        <p>{{ $appointment->formatted_time }}</p>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Booked On:</strong></p>
                        <p>{{ $appointment->created_at->format('d M, Y h:i A') }}</p>
                    </div>
                    
                    @if($appointment->vaccine)
                    <div class="col-md-6 mb-3">
                        <p class="mb-1"><strong>Vaccine:</strong></p>
                        <p>{{ $appointment->vaccine->name }} - {{ $appointment->vaccine->manufacturer }}</p>
                    </div>
                    @endif
                    
                    @if($appointment->reason)
                    <div class="col-12 mb-3">
                        <p class="mb-1"><strong>Reason for Appointment:</strong></p>
                        <p class="p-3 bg-light rounded">{{ $appointment->reason }}</p>
                    </div>
                    @endif
                    
                    @if($appointment->notes)
                    <div class="col-12 mb-3">
                        <p class="mb-1"><strong>Hospital Notes:</strong></p>
                        <p class="p-3 bg-light rounded">{{ $appointment->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Hospital Information -->
        <div class="card mt-4">
            <div class="card-header bg-gradient-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-hospital me-2"></i> Hospital Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-3">{{ $appointment->hospital->hospital_name }}</h5>
                        <p class="mb-2">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <strong>Address:</strong>
                        </p>
                        <p class="ms-4 mb-3">{{ $appointment->hospital->address }}, {{ $appointment->hospital->city }}, {{ $appointment->hospital->state }} - {{ $appointment->hospital->pincode }}</p>
                        
                        <p class="mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <strong>Contact:</strong>
                        </p>
                        <p class="ms-4 mb-3">{{ $appointment->hospital->contact_phone }}</p>
                        
                        <p class="mb-2">
                            <i class="fas fa-user-md text-primary me-2"></i>
                            <strong>Contact Person:</strong>
                        </p>
                        <p class="ms-4">{{ $appointment->hospital->contact_person }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="fas fa-info-circle text-info me-2"></i>Hospital Status</h6>
                                @if($appointment->hospital->status === 'approved')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Approved
                                    </span>
                                @elseif($appointment->hospital->status === 'pending')
                                    <span class="badge bg-warning px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending Approval
                                    </span>
                                @else
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-times-circle me-1"></i> Rejected
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <!-- Actions Card -->
        <div class="card">
            <div class="card-header bg-gradient-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs me-2"></i> Actions
                </h5>
            </div>
            <div class="card-body">
                @if($appointment->canBeCancelled())
                <button type="button" class="btn btn-outline-danger w-100 mb-3" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="fas fa-times-circle me-2"></i> Cancel Appointment
                </button>
                @endif
                
                <a href="{{ route('patient.hospitals.show', $appointment->hospital) }}" class="btn btn-outline-primary w-100 mb-3">
                    <i class="fas fa-hospital me-2"></i> View Hospital Profile
                </a>
                
                <a href="https://maps.google.com/?q={{ $appointment->hospital->latitude }},{{ $appointment->hospital->longitude }}" 
                   target="_blank" class="btn btn-outline-info w-100 mb-3">
                    <i class="fas fa-map-marked-alt me-2"></i> Get Directions
                </a>
                
                <button type="button" class="btn btn-outline-secondary w-100" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Print Details
                </button>
            </div>
        </div>

        <!-- Test Results (for test appointments) -->
        @if($appointment->type === 'test' && $appointment->testResult)
        <div class="card mt-4">
            <div class="card-header bg-gradient-warning text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-virus me-2"></i> Test Results
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Result:</strong></p>
                <span class="badge {{ $appointment->testResult->result === 'positive' ? 'bg-danger' : ($appointment->testResult->result === 'negative' ? 'bg-success' : 'bg-warning') }} px-3 py-2 mb-3">
                    {{ ucfirst($appointment->testResult->result) }}
                </span>
                
                <p class="mb-2"><strong>Test Date:</strong></p>
                <p>{{ \Carbon\Carbon::parse($appointment->testResult->test_date)->format('d M, Y') }}</p>
                
                <p class="mb-2"><strong>Tested By:</strong></p>
                <p>{{ $appointment->testResult->tested_by }}</p>
                
                @if($appointment->testResult->notes)
                <p class="mb-2"><strong>Notes:</strong></p>
                <p class="p-2 bg-light rounded">{{ $appointment->testResult->notes }}</p>
                @endif
                
                @if($appointment->testResult->certificate_path)
                <a href="{{ route('patient.test-results.download', $appointment->testResult) }}" 
                   class="btn btn-success w-100 mt-3">
                    <i class="fas fa-download me-2"></i> Download Certificate
                </a>
                @endif
            </div>
        </div>
        @endif

        <!-- Vaccination Record (for vaccination appointments) -->
        @if($appointment->type === 'vaccination' && $appointment->vaccinationRecord)
        <div class="card mt-4">
            <div class="card-header bg-gradient-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-syringe me-2"></i> Vaccination Record
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Dose Number:</strong></p>
                <span class="badge bg-primary px-3 py-2 mb-3">
                    Dose {{ $appointment->vaccinationRecord->dose_number }}
                </span>
                
                <p class="mb-2"><strong>Vaccination Date:</strong></p>
                <p>{{ \Carbon\Carbon::parse($appointment->vaccinationRecord->vaccination_date)->format('d M, Y') }}</p>
                
                <p class="mb-2"><strong>Batch Number:</strong></p>
                <p>{{ $appointment->vaccinationRecord->batch_number }}</p>
                
                <p class="mb-2"><strong>Administered By:</strong></p>
                <p>{{ $appointment->vaccinationRecord->administered_by }}</p>
                
                @if($appointment->vaccinationRecord->certificate_path)
                <a href="{{ route('patient.vaccination-records.download', $appointment->vaccinationRecord) }}" 
                   class="btn btn-success w-100 mt-3">
                    <i class="fas fa-download me-2"></i> Download Certificate
                </a>
                @endif
            </div>
        </div>
        @endif

        <!-- Important Information -->
        <div class="card mt-4">
            <div class="card-header bg-gradient-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i> Important Notes
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Arrive 15 minutes before appointment
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Bring ID proof and previous reports
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Wear a mask at all times
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Maintain social distancing
                    </li>
                    <li>
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Follow hospital safety protocols
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Appointment Modal -->
@if($appointment->canBeCancelled())
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-danger text-white">
                <h5 class="modal-title" id="cancelModalLabel">
                    <i class="fas fa-times-circle me-2"></i> Cancel Appointment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to cancel this appointment?</p>
                    
                    <div class="mb-3">
                        <label for="cancel_reason" class="form-label">Reason for Cancellation (Optional)</label>
                        <textarea name="reason" id="cancel_reason" class="form-control" rows="3" 
                                  placeholder="Please provide a reason for cancellation..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> Appointments cancelled less than 24 hours in advance may be subject to cancellation fees.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .card-header {
        border-bottom: none;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .bg-gradient-danger {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
</style>
@endpush