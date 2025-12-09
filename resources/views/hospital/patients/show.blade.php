@extends('layouts.hospital')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Patient Details</h4>
                    <a href="{{ route('hospital.patients') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Patients
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Patient Information -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Patient Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->name) }}&background=007bff&color=fff&size=150" 
                                             class="rounded-circle" alt="Patient Avatar" width="100">
                                        <h5 class="mt-2">{{ $patient->name }}</h5>
                                        <p class="text-muted">{{ $patient->email }}</p>
                                    </div>
                                    
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">Phone:</th>
                                            <td>{{ $patient->phone ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td>{{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('d M, Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td>{{ ucfirst($patient->gender) ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Address:</th>
                                            <td>{{ $patient->address ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>City:</th>
                                            <td>{{ $patient->city ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>State:</th>
                                            <td>{{ $patient->state ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Registered On:</th>
                                            <td>{{ $patient->created_at->format('d M, Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Appointments -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">Appointment History</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Type</th>
                                                    <th>Vaccine</th>
                                                    <th>Status</th>
                                                    <th>Result/Record</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($patient->appointments as $appointment)
                                                    <tr>
                                                        <td>{{ $appointment->appointment_date->format('d M, Y') }}</td>
                                                        <td>
                                                            <span class="badge badge-{{ $appointment->type == 'test' ? 'warning' : 'success' }}">
                                                                {{ ucfirst($appointment->type) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $appointment->vaccine->name ?? 'N/A' }}</td>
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
                                                        <td>
                                                            @if($appointment->type == 'test' && $appointment->testResult)
                                                                <span class="badge badge-{{ $appointment->testResult->result == 'positive' ? 'danger' : 'success' }}">
                                                                    {{ ucfirst($appointment->testResult->result) }}
                                                                </span>
                                                            @elseif($appointment->type == 'vaccination' && $appointment->vaccinationRecord)
                                                                <span class="badge badge-primary">
                                                                    Dose {{ $appointment->vaccinationRecord->dose_number }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('hospital.appointments.show', $appointment->id) }}" 
                                                               class="btn btn-sm btn-info" title="View Appointment">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            
                                                            @if($appointment->type == 'test' && $appointment->status == 'approved' && !$appointment->testResult)
                                                                <a href="{{ route('hospital.test-results.create', $appointment->id) }}" 
                                                                   class="btn btn-sm btn-success" title="Add Test Result">
                                                                    <i class="fas fa-file-medical"></i>
                                                                </a>
                                                            @endif
                                                            
                                                            @if($appointment->type == 'vaccination' && $appointment->status == 'approved' && !$appointment->vaccinationRecord)
                                                                <a href="{{ route('hospital.vaccinations.create', $appointment->id) }}" 
                                                                   class="btn btn-sm btn-primary" title="Record Vaccination">
                                                                    <i class="fas fa-syringe"></i>
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center">
                                                            <div class="py-3">
                                                                <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                                                <p class="text-muted">No appointments found for this patient.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Statistics -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-syringe"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Vaccination Appointments</span>
                                            <span class="info-box-number">
                                                {{ $patient->appointments->where('type', 'vaccination')->count() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-vial"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Test Appointments</span>
                                            <span class="info-box-number">
                                                {{ $patient->appointments->where('type', 'test')->count() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .info-box {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    .info-box-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        margin-right: 15px;
    }
    .info-box-content {
        flex: 1;
    }
    .info-box-text {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .info-box-number {
        font-size: 24px;
        font-weight: bold;
        color: #343a40;
    }
</style>
@endsection