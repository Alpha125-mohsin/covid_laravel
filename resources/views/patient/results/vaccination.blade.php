@extends('layouts.app')

@section('title', 'Vaccination Records - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-certificate me-2"></i> Vaccination Records</h2>
        <p class="text-muted">View your vaccination history and certificates</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($records->count() > 0)
        
        <!-- Vaccination Summary -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h3 class="text-primary">{{ $records->count() }}</h3>
                        <p class="text-muted">Total Doses Taken</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h3 class="text-success">{{ $records->max('dose_number') ?? 0 }}</h3>
                        <p class="text-muted">Maximum Dose Number</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h3 class="text-info">{{ $records->unique('appointment.vaccine_id')->count() }}</h3>
                        <p class="text-muted">Different Vaccines</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Vaccination Records Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Vaccine</th>
                        <th>Dose</th>
                        <th>Date</th>
                        <th>Hospital</th>
                        <th>Batch No.</th>
                        <th>Certificate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $record->appointment->vaccine->name ?? 'N/A' }}</strong><br>
                            <small class="text-muted">{{ $record->appointment->vaccine->manufacturer ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                Dose {{ $record->dose_number }}
                            </span>
                        </td>
                        <td>
                            {{ $record->vaccination_date->format('d M Y') }}<br>
                            <small class="text-muted">{{ $record->vaccination_date->diffForHumans() }}</small>
                        </td>
                        <td>
                            <strong>{{ $record->appointment->hospital->hospital_name }}</strong><br>
                            <small class="text-muted">{{ $record->appointment->hospital->city }}</small>
                        </td>
                        <td>
                            <code>{{ $record->batch_number }}</code>
                        </td>
                        <td>
                            @if($record->certificate_path)
                            <a href="#" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-download me-1"></i> Download
                            </a>
                            @else
                            <span class="text-muted">Not available</span>
                            @endif
                        </td>
                    </tr>
                    
                    @if($record->side_effects)
                    <tr class="bg-light">
                        <td colspan="7">
                            <strong>Side Effects:</strong> {{ $record->side_effects }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
            <h4>No Vaccination Records Found</h4>
            <p class="text-muted">You haven't taken any COVID-19 vaccinations yet.</p>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i> Book Vaccination
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Vaccination Information -->
<div class="card mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Vaccination Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-clock text-warning me-2"></i> After Vaccination</h6>
                    <ul class="small text-muted mb-0">
                        <li>Wait at clinic for 30 minutes</li>
                        <li>Monitor for side effects</li>
                        <li>Continue COVID precautions</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-shield-alt text-info me-2"></i> Protection Timeline</h6>
                    <ul class="small text-muted mb-0">
                        <li>Partial protection after 2-3 weeks</li>
                        <li>Full protection after 2nd dose</li>
                        <li>Booster may be needed</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6><i class="fas fa-exclamation-triangle text-danger me-2"></i> Common Side Effects</h6>
                    <ul class="small text-muted mb-0">
                        <li>Pain at injection site</li>
                        <li>Mild fever or fatigue</li>
                        <li>Headache or muscle pain</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection