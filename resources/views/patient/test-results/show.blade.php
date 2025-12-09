@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Test Result Details</h4>
                    <a href="{{ route('patient.test-results') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Results
                    </a>
                </div>
                <div class="card-body">
                    <!-- Test Result Info -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Test Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="mb-3">
                                            @if($testResult->result == 'positive')
                                                <i class="fas fa-virus fa-3x text-danger"></i>
                                            @elseif($testResult->result == 'negative')
                                                <i class="fas fa-check-circle fa-3x text-success"></i>
                                            @else
                                                <i class="fas fa-question-circle fa-3x text-warning"></i>
                                            @endif
                                        </div>
                                        <h3>
                                            <span class="badge badge-{{ $testResult->result == 'positive' ? 'danger' : ($testResult->result == 'negative' ? 'success' : 'warning') }} badge-lg">
                                                {{ ucfirst($testResult->result) }}
                                            </span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Test Date:</th>
                                            <td>{{ $testResult->test_date->format('d M, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Hospital:</th>
                                            <td>{{ $testResult->appointment->hospital->hospital_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tested By:</th>
                                            <td>{{ $testResult->tested_by }}</td>
                                        </tr>
                                        <tr>
                                            <th>Certificate No:</th>
                                            <td>{{ $testResult->certificate_path ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Report Date:</th>
                                            <td>{{ $testResult->created_at->format('d M, Y h:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if($testResult->notes)
                            <div class="mt-3">
                                <strong><i class="fas fa-sticky-note"></i> Notes:</strong>
                                <div class="alert alert-light mt-2">
                                    {{ $testResult->notes }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Vaccination Suggestions -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-syringe"></i> Vaccination Recommendations
                                @if($testResult->result == 'positive')
                                    <span class="badge badge-light float-right">After Recovery</span>
                                @elseif($testResult->result == 'negative')
                                    <span class="badge badge-light float-right">Preventive</span>
                                @endif
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-{{ $testResult->result == 'positive' ? 'warning' : 'info' }}">
                                <h5><i class="fas fa-info-circle"></i> {{ $suggestions['message'] }}</h5>
                                <p class="mb-0"><i class="fas fa-clock"></i> <strong>Recommended Timing:</strong> {{ $suggestions['timing'] }}</p>
                            </div>
                            
                            @if($suggestions['vaccines']->count() > 0)
                            <h6>Recommended Vaccines:</h6>
                            <div class="row">
                                @foreach($suggestions['vaccines'] as $vaccine)
                                <div class="col-md-4">
                                    <div class="card vaccine-card">
                                        <div class="card-body">
                                            <h6>{{ $vaccine->name }}</h6>
                                            <p class="mb-1"><small>Manufacturer: {{ $vaccine->manufacturer }}</small></p>
                                            <p class="mb-1"><small>Doses Required: {{ $vaccine->doses_required }}</small></p>
                                            <p class="mb-2"><small>Type: {{ $vaccine->type ?? 'N/A' }}</small></p>
                                            <a href="{{ route('patient.hospitals.search', ['service_type' => 'vaccination']) }}" 
                                               class="btn btn-primary btn-sm btn-block">
                                                <i class="fas fa-calendar-plus"></i> Book Vaccination
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            
                            @if($suggestions['existing_vaccinations']->count() > 0)
                            <div class="mt-4">
                                <h6><i class="fas fa-history"></i> Your Vaccination History:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Vaccine</th>
                                                <th>Dose</th>
                                                <th>Hospital</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($suggestions['existing_vaccinations'] as $record)
                                            <tr>
                                                <td>{{ $record->vaccination_date->format('d M, Y') }}</td>
                                                <td>{{ $record->appointment->vaccine->name }}</td>
                                                <td><span class="badge badge-primary">Dose {{ $record->dose_number }}</span></td>
                                                <td>{{ $record->appointment->hospital->hospital_name }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-body text-center">
                            <button type="button" class="btn btn-success download-test-result" 
                                    data-id="{{ $testResult->id }}">
                                <i class="fas fa-download"></i> Download Test Report
                            </button>
                            
                            <a href="{{ route('patient.hospitals.search', ['service_type' => 'vaccination']) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-syringe"></i> Book Vaccination Appointment
                            </a>
                            
                            <a href="{{ route('patient.appointments.show', $testResult->appointment_id) }}" 
                               class="btn btn-info">
                                <i class="fas fa-calendar"></i> View Appointment Details
                            </a>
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
    .vaccine-card {
        border: 1px solid #ddd;
        border-radius: 5px;
        transition: all 0.3s;
        height: 100%;
    }
    .vaccine-card:hover {
        border-color: #007bff;
        box-shadow: 0 2px 5px rgba(0,123,255,0.2);
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.download-test-result').click(function() {
            const resultId = $(this).data('id');
            const downloadUrl = "{{ route('patient.test-results.download', ':id') }}".replace(':id', resultId);
            
            // Show loading
            $(this).html('<i class="fas fa-spinner fa-spin"></i> Downloading...');
            
            // Redirect to download
            window.location.href = downloadUrl;
            
            // Reset button after 2 seconds
            setTimeout(() => {
                $(this).html('<i class="fas fa-download"></i> Download Test Report');
            }, 2000);
        });
    });
</script>
@endsection