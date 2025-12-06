@extends('layouts.app')

@section('title', 'Vaccination Records - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-certificate me-2"></i> Vaccination Records</h2>
            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
        <p class="text-muted">View your vaccination history and certificates</p>
    </div>
</div>

@if($records->count() > 0)
    <!-- Vaccination Summary -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h3 class="text-primary mb-1">{{ $records->count() }}</h3>
                    <p class="text-muted mb-0 small">Total Doses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h3 class="text-success mb-1">{{ $records->max('dose_number') ?? 0 }}</h3>
                    <p class="text-muted mb-0 small">Maximum Dose</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h3 class="text-info mb-1">
                        {{ $records->unique(function($item) {
                            return $item->appointment->vaccine_id ?? null;
                        })->count() }}
                    </h3>
                    <p class="text-muted mb-0 small">Vaccine Types</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h3 class="text-warning mb-1">
                        {{ $records->sortByDesc('vaccination_date')->first()->vaccination_date->format('M Y') ?? 'N/A' }}
                    </h3>
                    <p class="text-muted mb-0 small">Last Vaccination</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Vaccination Records -->
    @foreach($records as $record)
    <div class="card mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">
                    <i class="fas fa-syringe me-2"></i>
                    {{ $record->appointment->vaccine->name ?? 'Vaccination' }} - Dose {{ $record->dose_number }}
                </h5>
            </div>
            <span class="badge bg-light text-dark">
                {{ $record->vaccination_date->format('d M Y') }}
            </span>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-hospital me-2 text-primary"></i> Vaccination Center</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Hospital:</strong></td>
                            <td>{{ $record->appointment->hospital->hospital_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $record->appointment->hospital->address }}, {{ $record->appointment->hospital->city }}</td>
                        </tr>
                        <tr>
                            <td><strong>Administered By:</strong></td>
                            <td>{{ $record->administered_by }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h6><i class="fas fa-info-circle me-2 text-info"></i> Vaccination Details</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Vaccine:</strong></td>
                            <td>{{ $record->appointment->vaccine->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Manufacturer:</strong></td>
                            <td>{{ $record->appointment->vaccine->manufacturer ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dose Number:</strong></td>
                            <td>
                                <span class="badge bg-primary">Dose {{ $record->dose_number }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Batch Number:</strong></td>
                            <td><code>{{ $record->batch_number }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>Vaccination Date:</strong></td>
                            <td>{{ $record->vaccination_date->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($record->side_effects)
            <div class="border-top pt-3 mt-3">
                <h6><i class="fas fa-exclamation-triangle me-2 text-warning"></i> Side Effects Reported</h6>
                <p class="mb-0">{{ $record->side_effects }}</p>
            </div>
            @endif
            
            <!-- Next Dose Recommendation -->
            @if($record->dose_number < 2 && $record->appointment->vaccine)
            <div class="border-top pt-3 mt-3">
                <div class="alert alert-info">
                    <h6><i class="fas fa-calendar-alt me-2"></i> Next Dose Recommendation</h6>
                    <p class="mb-2">
                        <strong>{{ $record->appointment->vaccine->name }}</strong> requires 
                        <strong>{{ $record->appointment->vaccine->total_doses > 1 ? $record->appointment->vaccine->total_doses . ' doses' : 'a single dose' }}</strong> for complete protection.
                    </p>
                    @if($record->appointment->vaccine->total_doses > 1)
                    <ul class="mb-0">
                        <li>Your next dose (Dose {{ $record->dose_number + 1 }}) is recommended in 4-12 weeks</li>
                        <li>Complete all doses for maximum protection</li>
                        <li>Book your next appointment in advance</li>
                    </ul>
                    <div class="mt-3">
                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-info">
                            <i class="fas fa-calendar-plus me-2"></i> Schedule Next Dose
                        </a>
                    </div>
                    @else
                    <p class="mb-0">You have completed the single dose vaccination. No further doses are required.</p>
                    @endif
                </div>
            </div>
            @endif
            
            @if($record->certificate_path)
            <div class="border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-award me-2 text-success"></i> Vaccination Certificate</h6>
                    <div class="btn-group">
                        <a href="#" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-eye me-2"></i> View Certificate
                        </a>
                        <a href="#" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-2"></i> Download
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endforeach
@else
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-syringe fa-4x text-muted mb-4"></i>
        <h4>No Vaccination Records Found</h4>
        <p class="text-muted mb-4">You haven't taken any COVID-19 vaccinations yet.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i> Find Vaccination Centers
            </a>
            <a href="{{ route('patient.test-results') }}" class="btn btn-outline-primary">
                <i class="fas fa-file-medical-alt me-2"></i> Check Test Results
            </a>
        </div>
    </div>
</div>
@endif

<!-- Vaccination Information -->
<div class="card mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Vaccination Benefits & Guidelines</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-shield-alt text-primary me-2"></i> Protection Timeline</h6>
                    <ul class="small text-muted mb-0">
                        <li>Partial protection after 2-3 weeks of first dose</li>
                        <li>Full protection after 1-2 weeks of final dose</li>
                        <li>Booster doses may be recommended</li>
                        <li>Continue following safety guidelines</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-heartbeat text-danger me-2"></i> Health Benefits</h6>
                    <ul class="small text-muted mb-0">
                        <li>Reduces risk of severe illness</li>
                        <li>Lowers hospitalization rates</li>
                        <li>Decreases transmission to others</li>
                        <li>Helps achieve community immunity</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i> Common Side Effects</h6>
                    <ul class="small text-muted mb-0">
                        <li>Pain, redness at injection site</li>
                        <li>Mild fever, fatigue, headache</li>
                        <li>Muscle pain, chills, nausea</li>
                        <li>Side effects usually mild and temporary</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-sm td {
        padding: 0.5rem;
        border-top: 1px solid #dee2e6;
    }
    
    .table-sm tr:first-child td {
        border-top: none;
    }
    
    code {
        background-color: #f8f9fa;
        padding: 2px 5px;
        border-radius: 3px;
        font-family: monospace;
    }
</style>
@endsection