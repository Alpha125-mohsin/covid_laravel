@extends('layouts.admin')

@section('title', 'Appointment Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Appointment Details - #{{ $appointment->id }}</h5>
                    <a href="{{ route('admin.appointments.pending') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Pending
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Appointment Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6>Appointment Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Appointment ID:</th>
                                            <td>#{{ $appointment->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Type:</th>
                                            <td>
                                                <span class="badge bg-{{ $appointment->type == 'test' ? 'info' : 'success' }}">
                                                    {{ ucfirst($appointment->type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @php
                                                    $statusClass = '';
                                                    switch($appointment->status) {
                                                        case 'pending': $statusClass = 'warning'; break;
                                                        case 'approved': $statusClass = 'success'; break;
                                                        case 'rejected': $statusClass = 'danger'; break;
                                                        case 'completed': $statusClass = 'info'; break;
                                                        default: $statusClass = 'secondary';
                                                    }
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }}">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Appointment Date:</th>
                                            <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Appointment Time:</th>
                                            <td>{{ $appointment->appointment_time }}</td>
                                        </tr>
                                        @if($appointment->vaccine)
                                        <tr>
                                            <th>Vaccine:</th>
                                            <td>{{ $appointment->vaccine->name }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Reason:</th>
                                            <td>{{ $appointment->reason ?? 'Not specified' }}</td>
                                        </tr>
                                        @if($appointment->rejection_reason)
                                        <tr>
                                            <th>Rejection Reason:</th>
                                            <td class="text-danger">{{ $appointment->rejection_reason }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Created On:</th>
                                            <td>{{ $appointment->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    </table>
                                    
                                    @if($appointment->status == 'pending')
                                    <div class="mt-3">
                                        <form action="{{ route('admin.appointments.approve', $appointment->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-check"></i> Approve Appointment
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal">
                                            <i class="fas fa-times"></i> Reject Appointment
                                        </button>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Patient Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6>Patient Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar-lg me-3">
                                            <div class="avatar-title bg-light text-primary rounded-circle">
                                                {{ substr($appointment->patient->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <h5>{{ $appointment->patient->name }}</h5>
                                            <p class="text-muted mb-0">{{ $appointment->patient->email }}</p>
                                        </div>
                                    </div>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Phone:</th>
                                            <td>{{ $appointment->patient->phone ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Address:</th>
                                            <td>{{ $appointment->patient->address ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>City:</th>
                                            <td>{{ $appointment->patient->city ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>State:</th>
                                            <td>{{ $appointment->patient->state ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Registered On:</th>
                                            <td>{{ $appointment->patient->created_at->format('d M Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hospital Information -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Hospital Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Hospital Name:</th>
                                            <td>{{ $appointment->hospital->hospital_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>License Number:</th>
                                            <td>{{ $appointment->hospital->license_number }}</td>
                                        </tr>
                                        <tr>
                                            <th>Contact Person:</th>
                                            <td>{{ $appointment->hospital->contact_person }}</td>
                                        </tr>
                                        <tr>
                                            <th>Contact Phone:</th>
                                            <td>{{ $appointment->hospital->contact_phone }}</td>
                                        </tr>
                                        <tr>
                                            <th>Address:</th>
                                            <td>{{ $appointment->hospital->address }}</td>
                                        </tr>
                                        <tr>
                                            <th>City:</th>
                                            <td>{{ $appointment->hospital->city }}, {{ $appointment->hospital->state }}</td>
                                        </tr>
                                        <tr>
                                            <th>Pincode:</th>
                                            <td>{{ $appointment->hospital->pincode }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Test Result/Vaccination Record -->
                        @if($appointment->testResult || $appointment->vaccinationRecord)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>
                                        @if($appointment->type == 'test')
                                            Test Result
                                        @else
                                            Vaccination Record
                                        @endif
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($appointment->testResult)
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">Test Type:</th>
                                                <td>{{ $appointment->testResult->test_type }}</td>
                                            </tr>
                                            <tr>
                                                <th>Result:</th>
                                                <td>
                                                    <span class="badge bg-{{ $appointment->testResult->result == 'positive' ? 'danger' : 'success' }}">
                                                        {{ ucfirst($appointment->testResult->result) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Test Date:</th>
                                                <td>{{ \Carbon\Carbon::parse($appointment->testResult->test_date)->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Result Date:</th>
                                                <td>{{ \Carbon\Carbon::parse($appointment->testResult->result_date)->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Notes:</th>
                                                <td>{{ $appointment->testResult->notes ?? 'No notes' }}</td>
                                            </tr>
                                        </table>
                                    @elseif($appointment->vaccinationRecord)
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">Dose Number:</th>
                                                <td>Dose {{ $appointment->vaccinationRecord->dose_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Vaccination Date:</th>
                                                <td>{{ \Carbon\Carbon::parse($appointment->vaccinationRecord->vaccination_date)->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Batch Number:</th>
                                                <td>{{ $appointment->vaccinationRecord->batch_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Administered By:</th>
                                                <td>{{ $appointment->vaccinationRecord->administered_by }}</td>
                                            </tr>
                                            <tr>
                                                <th>Next Dose Date:</th>
                                                <td>
                                                    @if($appointment->vaccinationRecord->next_dose_date)
                                                        {{ \Carbon\Carbon::parse($appointment->vaccinationRecord->next_dose_date)->format('d M Y') }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.appointments.reject', $appointment->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reject Appointment #{{ $appointment->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection</label>
                        <textarea name="rejection_reason" class="form-control" rows="4" 
                                  placeholder="Enter reason for rejecting this appointment..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection