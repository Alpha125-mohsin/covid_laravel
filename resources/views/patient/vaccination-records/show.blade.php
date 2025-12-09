@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vaccination Record Details</h4>
                    <a href="{{ route('patient.vaccination-records') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Records
                    </a>
                </div>
                <div class="card-body">
                    <!-- Vaccination Record Info -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Vaccination Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-syringe fa-4x text-primary"></i>
                                    </div>
                                    <h3>
                                        <span class="badge badge-primary badge-lg">
                                            Dose {{ $vaccinationRecord->dose_number }}
                                        </span>
                                    </h3>
                                </div>
                                <div class="col-md-9">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="35%">Vaccination Date:</th>
                                            <td>{{ $vaccinationRecord->vaccination_date->format('d M, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Vaccine:</th>
                                            <td>{{ $vaccinationRecord->appointment->vaccine->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Manufacturer:</th>
                                            <td>{{ $vaccinationRecord->appointment->vaccine->manufacturer }}</td>
                                        </tr>
                                        <tr>
                                            <th>Batch Number:</th>
                                            <td><code>{{ $vaccinationRecord->batch_number }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Hospital:</th>
                                            <td>{{ $vaccinationRecord->appointment->hospital->hospital_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Administered By:</th>
                                            <td>{{ $vaccinationRecord->administered_by }}</td>
                                        </tr>
                                        <tr>
                                            <th>Certificate No:</th>
                                            <td>{{ $vaccinationRecord->certificate_path ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if($vaccinationRecord->side_effects)
                            <div class="mt-3">
                                <strong><i class="fas fa-exclamation-triangle"></i> Side Effects:</strong>
                                <div class="alert alert-warning mt-2">
                                    {{ $vaccinationRecord->side_effects }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Next Dose Recommendation -->
                    @if($nextDose)
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check"></i> Next Dose Recommendation
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success">
                                <h5><i class="fas fa-bell"></i> {{ $nextDose['message'] }}</h5>
                                <div class="mt-3">
                                    <p class="mb-1"><strong>Next Dose Number:</strong> {{ $nextDose['dose_number'] }}</p>
                                    <p class="mb-1"><strong>Recommended Date:</strong> {{ date('F d, Y', strtotime($nextDose['recommended_date'])) }}</p>
                                    <p class="mb-0"><strong>Vaccine:</strong> {{ $vaccinationRecord->appointment->vaccine->name }}</p>
                                </div>
                            </div>
                            
                            <div class="text-center mt-3">
                                <a href="{{ route('patient.hospitals.search', ['service_type' => 'vaccination']) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Book Next Dose Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Vaccine Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Vaccine Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>{{ $vaccinationRecord->appointment->vaccine->name }}</h6>
                                    <p class="mb-1"><strong>Manufacturer:</strong> {{ $vaccinationRecord->appointment->vaccine->manufacturer }}</p>
                                    <p class="mb-1"><strong>Type:</strong> {{ $vaccinationRecord->appointment->vaccine->type ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Total Doses Required:</strong> {{ $vaccinationRecord->appointment->vaccine->doses_required }}</p>
                                    <p class="mb-0"><strong>Description:</strong></p>
                                    <p class="text-muted">{{ $vaccinationRecord->appointment->vaccine->description ?? 'No description available.' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Your Vaccination Progress</h6>
                                    <div class="progress mb-3" style="height: 25px;">
                                        @php
                                            $progress = ($vaccinationRecord->dose_number / $vaccinationRecord->appointment->vaccine->doses_required) * 100;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $progress }}%;" 
                                             aria-valuenow="{{ $progress }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            Dose {{ $vaccinationRecord->dose_number }} of {{ $vaccinationRecord->appointment->vaccine->doses_required }}
                                        </div>
                                    </div>
                                    <p class="text-center">
                                        @if($vaccinationRecord->dose_number == $vaccinationRecord->appointment->vaccine->doses_required)
                                            <span class="badge badge-success">✓ Vaccination Complete</span>
                                        @else
                                            <span class="badge badge-warning">In Progress</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-body text-center">
                            <button type="button" class="btn btn-success download-vaccination-certificate" 
                                    data-id="{{ $vaccinationRecord->id }}">
                                <i class="fas fa-download"></i> Download Vaccination Certificate
                            </button>
                            
                            <a href="{{ route('patient.appointments.show', $vaccinationRecord->appointment_id) }}" 
                               class="btn btn-info">
                                <i class="fas fa-calendar"></i> View Appointment Details
                            </a>
                            
                            @if($nextDose)
                            <a href="{{ route('patient.hospitals.search', ['service_type' => 'vaccination']) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-calendar-plus"></i> Book Next Dose
                            </a>
                            @endif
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
    .badge-lg {
        font-size: 1.2rem;
        padding: 0.5rem 1rem;
    }
    .progress {
        border-radius: 5px;
    }
    .progress-bar {
        font-size: 14px;
        font-weight: bold;
        line-height: 25px;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.download-vaccination-certificate').click(function() {
            const recordId = $(this).data('id');
            const downloadUrl = "{{ route('patient.vaccination-records.download', ':id') }}".replace(':id', recordId);
            
            // Show loading
            $(this).html('<i class="fas fa-spinner fa-spin"></i> Downloading...');
            
            // Redirect to download
            window.location.href = downloadUrl;
            
            // Reset button after 2 seconds
            setTimeout(() => {
                $(this).html('<i class="fas fa-download"></i> Download Vaccination Certificate');
            }, 2000);
        });
    });
</script>
@endsection