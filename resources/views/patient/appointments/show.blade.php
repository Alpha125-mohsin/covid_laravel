@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Appointment Details</h4>
                    <a href="{{ route('patient.appointments') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Appointments
                    </a>
                </div>
                <div class="card-body">
                    <!-- Appointment Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Appointment Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">Date:</th>
                                            <td>{{ $appointment->appointment_date->format('d M, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Time:</th>
                                            <td>{{ $appointment->appointment_date->format('h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Type:</th>
                                            <td>
                                                <span class="badge badge-{{ $appointment->type == 'test' ? 'warning' : 'success' }}">
                                                    {{ ucfirst($appointment->type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'approved' => 'info',
                                                        'completed' => 'success',
                                                        'cancelled' => 'danger',
                                                        'rejected' => 'secondary'
                                                    ];
                                                @endphp
                                                <span class="badge badge-{{ $statusColors[$appointment->status] ?? 'secondary' }}">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Created On:</th>
                                            <td>{{ $appointment->created_at->format('d M, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Reason:</th>
                                            <td>{{ $appointment->reason ?? 'Not specified' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Hospital Information</h6>
                                </div>
                                <div class="card-body">
                                    <h6>{{ $appointment->hospital->hospital_name }}</h6>
                                    <p class="mb-1">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        {{ $appointment->hospital->address }}, {{ $appointment->hospital->city }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-phone"></i> {{ $appointment->hospital->contact_phone }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-user-md"></i> {{ $appointment->hospital->contact_person }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($appointment->vaccine)
                            <div class="card mt-3">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">Vaccine Information</h6>
                                </div>
                                <div class="card-body">
                                    <h6>{{ $appointment->vaccine->name }}</h6>
                                    <p class="mb-1"><strong>Manufacturer:</strong> {{ $appointment->vaccine->manufacturer }}</p>
                                    <p class="mb-1"><strong>Type:</strong> {{ $appointment->vaccine->type ?? 'N/A' }}</p>
                                    <p class="mb-0"><strong>Doses Required:</strong> {{ $appointment->vaccine->doses_required }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Test Results or Vaccination Record -->
                    @if($appointment->type == 'test' && $appointment->testResult)
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Test Results</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Result:</strong><br>
                                    <span class="badge badge-{{ $appointment->testResult->result == 'positive' ? 'danger' : 'success' }} badge-lg">
                                        {{ ucfirst($appointment->testResult->result) }}
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Test Date:</strong><br>
                                    {{ $appointment->testResult->test_date->format('d M, Y') }}
                                </div>
                                <div class="col-md-4">
                                    <strong>Tested By:</strong><br>
                                    {{ $appointment->testResult->tested_by }}
                                </div>
                            </div>
                            @if($appointment->testResult->notes)
                            <div class="mt-3">
                                <strong>Notes:</strong>
                                <p class="mb-0">{{ $appointment->testResult->notes }}</p>
                            </div>
                            @endif
                            
                            <div class="mt-3">
                                <a href="{{ route('patient.test-results.show', $appointment->testResult->id) }}" 
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-file-medical"></i> View Detailed Result
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($appointment->type == 'vaccination' && $appointment->vaccinationRecord)
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Vaccination Record</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Dose Number:</strong><br>
                                    <span class="badge badge-primary badge-lg">
                                        Dose {{ $appointment->vaccinationRecord->dose_number }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Vaccination Date:</strong><br>
                                    {{ $appointment->vaccinationRecord->vaccination_date->format('d M, Y') }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Batch Number:</strong><br>
                                    <code>{{ $appointment->vaccinationRecord->batch_number }}</code>
                                </div>
                                <div class="col-md-3">
                                    <strong>Administered By:</strong><br>
                                    {{ $appointment->vaccinationRecord->administered_by }}
                                </div>
                            </div>
                            
                            @if($appointment->vaccinationRecord->side_effects)
                            <div class="mt-3">
                                <strong>Side Effects:</strong>
                                <p class="mb-0">{{ $appointment->vaccinationRecord->side_effects }}</p>
                            </div>
                            @endif
                            
                            <div class="mt-3">
                                <a href="{{ route('patient.vaccination-records.show', $appointment->vaccinationRecord->id) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-syringe"></i> View Vaccination Details
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-body text-center">
                            @if(in_array($appointment->status, ['pending', 'approved']))
                                <button type="button" class="btn btn-danger cancel-appointment" 
                                        data-id="{{ $appointment->id }}">
                                    <i class="fas fa-times"></i> Cancel Appointment
                                </button>
                            @endif
                            
                            @if($appointment->status == 'approved' && $appointment->appointment_date > now())
                                <a href="#" class="btn btn-info">
                                    <i class="fas fa-calendar-alt"></i> Add to Calendar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Appointment Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Appointment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cancellation_reason">Reason for Cancellation (Optional)</label>
                        <textarea name="cancellation_reason" id="cancellation_reason" 
                                  class="form-control" rows="3" 
                                  placeholder="Please provide a reason for cancellation..."></textarea>
                    </div>
                    <p class="text-danger">Are you sure you want to cancel this appointment?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No, Keep It</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.cancel-appointment').click(function() {
            $('#cancelModal').modal('show');
        });
    });
</script>
@endsection