@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">{{ $hospital->hospital_name }}</h4>
                    <a href="{{ route('patient.hospitals.search') }}" class="btn btn-light btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Search
                    </a>
                </div>
                <div class="card-body">
                    <!-- Hospital Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="fas fa-hospital"></i> Hospital Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th width="40%"><i class="fas fa-map-marker-alt"></i> Address:</th>
                                            <td>{{ $hospital->address }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-city"></i> City:</th>
                                            <td>{{ $hospital->city }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-globe"></i> State:</th>
                                            <td>{{ $hospital->state }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-envelope"></i> Pincode:</th>
                                            <td>{{ $hospital->pincode }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-phone"></i> Contact:</th>
                                            <td>{{ $hospital->contact_phone }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-user-md"></i> Contact Person:</th>
                                            <td>{{ $hospital->contact_person }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-id-card"></i> License:</th>
                                            <td>{{ $hospital->license_number }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-calendar-alt"></i> Established:</th>
                                            <td>{{ \Carbon\Carbon::parse($hospital->established_date)->format('d M, Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Statistics -->
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Hospital Statistics</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="display-4">{{ $stats['total_appointments'] ?? 0 }}</div>
                                            <div class="small text-muted">Total Appointments</div>
                                        </div>
                                        <div class="col-4">
                                            <div class="display-4">{{ $stats['completed_appointments'] ?? 0 }}</div>
                                            <div class="small text-muted">Completed</div>
                                        </div>
                                        <div class="col-4">
                                            <div class="display-4">{{ $stats['available_vaccine_types'] ?? 0 }}</div>
                                            <div class="small text-muted">Vaccine Types</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Available Vaccines -->
                            @if($hospital->vaccines && $hospital->vaccines->count() > 0)
                            <div class="card">
                                <div class="card-header bg-warning text-white">
                                    <h6 class="mb-0"><i class="fas fa-syringe"></i> Available Vaccines</h6>
                                </div>
                                <div class="card-body">
                                    <div class="list-group">
                                        @foreach($hospital->vaccines as $vaccine)
                                        <div class="list-group-item">
                                            <h6 class="mb-1">{{ $vaccine->name }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-industry"></i> {{ $vaccine->manufacturer }} |
                                                <i class="fas fa-syringe"></i> {{ $vaccine->doses_required }} doses |
                                                <span class="badge badge-success">Available</span>
                                            </small>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Book Appointment Section -->
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-plus"></i> Book Appointment at This Hospital
                            </h5>
                        </div>
                        <div class="card-body text-center py-4">
                            <p class="lead mb-4">You can book either COVID-19 test or vaccination appointment.</p>
                            
                            @if($hospital->vaccines && $hospital->vaccines->count() > 0)
                                <p class="text-info">
                                    <i class="fas fa-info-circle"></i>
                                    This hospital offers {{ $hospital->vaccines->count() }} vaccine type(s) for vaccination.
                                </p>
                            @endif
                            
                            <a href="{{ route('patient.appointments.create', $hospital->id) }}" 
                               class="btn btn-success btn-lg px-5">
                                <i class="fas fa-calendar-check"></i> Book Appointment Now
                            </a>
                            
                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-clock"></i> Appointment Process:</h6>
                                    <ol class="mb-0">
                                        <li>Fill the appointment form with your details</li>
                                        <li>Select preferred date and time</li>
                                        <li>Hospital will review and approve your appointment</li>
                                        <li>You'll receive confirmation via email</li>
                                    </ol>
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