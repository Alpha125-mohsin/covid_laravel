@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Medical Summary</h4>
                    <div class="card-tools">
                        <button onclick="window.print()" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Print Summary
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Patient Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Patient Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($summary['patient_info']->name) }}&background=3498db&color=fff&size=100" 
                                         class="rounded-circle mb-2" alt="Profile">
                                    <h5>{{ $summary['patient_info']->name }}</h5>
                                    <p class="text-muted">{{ $summary['patient_info']->email }}</p>
                                </div>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><strong>Age:</strong><br>
                                                @if($summary['patient_info']->dob)
                                                    {{ \Carbon\Carbon::parse($summary['patient_info']->dob)->age }} years
                                                @else
                                                    N/A
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>Gender:</strong><br>
                                                {{ $summary['patient_info']->gender ? ucfirst($summary['patient_info']->gender) : 'N/A' }}
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>Blood Group:</strong><br>
                                                {{ $summary['patient_info']->blood_group ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Emergency Contact:</strong><br>
                                                {{ $summary['patient_info']->emergency_contact ?? 'N/A' }}
                                                @if($summary['patient_info']->emergency_contact_name)
                                                    <br><small>({{ $summary['patient_info']->emergency_contact_name }})</small>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Address:</strong><br>
                                                {{ $summary['patient_info']->address ?? 'N/A' }}, 
                                                {{ $summary['patient_info']->city ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Latest Test Results -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Latest Test Results</h5>
                        </div>
                        <div class="card-body">
                            @if($summary['latest_test'])
                            <div class="alert alert-{{ $summary['latest_test']->result == 'positive' ? 'danger' : 'success' }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h6>Latest Test Result:</h6>
                                        <span class="badge badge-{{ $summary['latest_test']->result == 'positive' ? 'danger' : 'success' }} badge-lg">
                                            {{ ucfirst($summary['latest_test']->result) }}
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Date:</strong><br>
                                        {{ $summary['latest_test']->test_date->format('d M, Y') }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Hospital:</strong><br>
                                        {{ $summary['latest_test']->appointment->hospital->hospital_name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Tested By:</strong><br>
                                        {{ $summary['latest_test']->tested_by }}</p>
                                    </div>
                                </div>
                            </div>
                            @else
                            <p class="text-center text-muted">No test results available.</p>
                            @endif
                            
                            <div class="text-center">
                                <a href="{{ route('patient.test-results') }}" class="btn btn-outline-info btn-sm">
                                    View All Test Results
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Vaccination Summary -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Vaccination Summary</h5>
                        </div>
                        <div class="card-body">
                            @if($summary['latest_vaccination'])
                            <div class="alert alert-success">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h6>Latest Vaccination:</h6>
                                        <span class="badge badge-primary badge-lg">
                                            Dose {{ $summary['latest_vaccination']->dose_number }}
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Date:</strong><br>
                                        {{ $summary['latest_vaccination']->vaccination_date->format('d M, Y') }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Vaccine:</strong><br>
                                        {{ $summary['latest_vaccination']->appointment->vaccine->name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Hospital:</strong><br>
                                        {{ $summary['latest_vaccination']->appointment->hospital->hospital_name }}</p>
                                    </div>
                                </div>
                            </div>
                            @else
                            <p class="text-center text-muted">No vaccination records available.</p>
                            @endif
                            
                            <!-- Vaccine Progress -->
                            @if(count($vaccinesTaken) > 0)
                            <h6>Vaccination Progress:</h6>
                            <div class="row">
                                @foreach($vaccinesTaken as $vaccineId => $data)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>{{ $data['vaccine']->name }}</h6>
                                            <p class="mb-1"><small>Manufacturer: {{ $data['vaccine']->manufacturer }}</small></p>
                                            <div class="progress mb-2" style="height: 20px;">
                                                @php
                                                    $dosesTaken = count($data['doses']);
                                                    $totalDoses = $data['vaccine']->doses_required;
                                                    $progress = ($dosesTaken / $totalDoses) * 100;
                                                @endphp
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $progress }}%;" 
                                                     aria-valuenow="{{ $progress }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $dosesTaken }}/{{ $totalDoses }} Doses
                                                </div>
                                            </div>
                                            <p class="mb-0">
                                                <small>
                                                    @if($dosesTaken == $totalDoses)
                                                        <span class="badge badge-success">✓ Complete</span>
                                                    @elseif($dosesTaken > 0)
                                                        <span class="badge badge-warning">In Progress</span>
                                                    @endif
                                                    Last dose: {{ $data['doses'][0]->vaccination_date->format('d M, Y') }}
                                                </small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            
                            <div class="text-center">
                                <a href="{{ route('patient.vaccination-records') }}" class="btn btn-outline-success btn-sm">
                                    View All Vaccination Records
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Health Recommendations -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Health Recommendations</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-light">
                                        <h6><i class="fas fa-stethoscope"></i> General Health Tips</h6>
                                        <ul class="mb-0">
                                            <li>Wash hands frequently with soap and water</li>
                                            <li>Wear a mask in crowded places</li>
                                            <li>Maintain social distancing</li>
                                            <li>Get adequate sleep and exercise</li>
                                            <li>Stay hydrated and eat nutritious food</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-light">
                                        <h6><i class="fas fa-calendar-check"></i> Next Steps</h6>
                                        <ul class="mb-0">
                                            @if($summary['latest_test'] && $summary['latest_test']->result == 'positive')
                                                <li>Consider vaccination after 14 days of recovery</li>
                                                <li>Monitor symptoms and consult doctor if needed</li>
                                            @endif
                                            @if(count($vaccinesTaken) > 0)
                                                @foreach($vaccinesTaken as $vaccineId => $data)
                                                    @if(count($data['doses']) < $data['vaccine']->doses_required)
                                                        <li>Next dose of {{ $data['vaccine']->name }} is due</li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li>Consider getting vaccinated for COVID-19 protection</li>
                                            @endif
                                            <li>Schedule regular health check-ups</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Print Summary -->
                    <div class="card d-print-none">
                        <div class="card-body text-center">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Print Medical Summary
                            </button>
                            <a href="{{ route('patient.profile') }}" class="btn btn-secondary">
                                <i class="fas fa-user"></i> Back to Profile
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
    @media print {
        .d-print-none {
            display: none !important;
        }
        .card-header {
            background-color: #f8f9fa !important;
            color: #000 !important;
            border-bottom: 2px solid #000;
        }
        .alert {
            border: 1px solid #ddd;
        }
    }
    
    .badge-lg {
        font-size: 1.1rem;
        padding: 0.4rem 0.8rem;
    }
    .progress {
        border-radius: 10px;
    }
</style>
@endsection