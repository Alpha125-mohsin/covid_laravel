@extends('layouts.admin')

@section('title', 'Hospital Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Hospital Details</h5>
                    <div class="btn-group">
                        <a href="{{ route('admin.hospitals') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <form action="{{ route('admin.hospitals.update-status', $hospital->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="{{ $hospital->status == 'approved' ? 'rejected' : 'approved' }}">
                            <button type="submit" class="btn btn-{{ $hospital->status == 'approved' ? 'danger' : 'success' }} btn-sm">
                                <i class="fas fa-{{ $hospital->status == 'approved' ? 'times' : 'check' }}"></i>
                                {{ $hospital->status == 'approved' ? 'Reject' : 'Approve' }}
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Hospital Information -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="avatar-xl mx-auto mb-3">
                                        <div class="avatar-title bg-light text-primary rounded-circle" 
                                             style="width: 100px; height: 100px; line-height: 100px; font-size: 48px;">
                                            {{ substr($hospital->hospital_name, 0, 1) }}
                                        </div>
                                    </div>
                                    <h4>{{ $hospital->hospital_name }}</h4>
                                    <p class="text-muted">{{ $hospital->user->email ?? 'No email' }}</p>
                                    
                                    <!-- Status Badge -->
                                    @php
                                        $statusClass = '';
                                        $statusText = '';
                                        switch($hospital->status) {
                                            case 'pending':
                                                $statusClass = 'warning';
                                                $statusText = 'Pending';
                                                break;
                                            case 'approved':
                                                $statusClass = 'success';
                                                $statusText = 'Approved';
                                                break;
                                            case 'rejected':
                                                $statusClass = 'danger';
                                                $statusText = 'Rejected';
                                                break;
                                            default:
                                                $statusClass = 'secondary';
                                                $statusText = ucfirst($hospital->status);
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }} fs-6">{{ $statusText }}</span>
                                    
                                    <div class="mt-4 text-start">
                                        <p><strong><i class="fas fa-id-card me-2"></i> License:</strong> {{ $hospital->license_number }}</p>
                                        <p><strong><i class="fas fa-user me-2"></i> Contact:</strong> {{ $hospital->contact_person }}</p>
                                        <p><strong><i class="fas fa-phone me-2"></i> Phone:</strong> {{ $hospital->contact_phone }}</p>
                                        <p><strong><i class="fas fa-map-marker-alt me-2"></i> Address:</strong> {{ $hospital->address }}</p>
                                        <p><strong><i class="fas fa-city me-2"></i> City:</strong> {{ $hospital->city }}, {{ $hospital->state }}</p>
                                        <p><strong><i class="fas fa-map-pin me-2"></i> Pincode:</strong> {{ $hospital->pincode }}</p>
                                        <p><strong><i class="fas fa-calendar me-2"></i> Registered:</strong> {{ $hospital->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hospital Statistics and Details -->
                        <div class="col-md-8">
                            <!-- Statistics -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h2>{{ $hospital->appointments->count() }}</h2>
                                            <p>Total Appointments</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h2>{{ $hospital->vaccines->count() }}</h2>
                                            <p>Available Vaccines</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <h2>{{ $hospital->appointments->where('status', 'completed')->count() }}</h2>
                                            <p>Completed Services</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vaccine Inventory -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6>Vaccine Inventory</h6>
                                </div>
                                <div class="card-body">
                                    @if($hospital->vaccines->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Vaccine Name</th>
                                                    <th>Quantity</th>
                                                    <th>Type</th>
                                                    <th>Manufacturer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($hospital->vaccines as $vaccine)
                                                <tr>
                                                    <td>{{ $vaccine->name }}</td>
                                                    <td><span class="badge bg-primary">{{ $vaccine->pivot->quantity ?? 0 }}</span></td>
                                                    <td>{{ $vaccine->type ?? 'N/A' }}</td>
                                                    <td>{{ $vaccine->manufacturer ?? 'N/A' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                    <p class="text-muted">No vaccine inventory found.</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Recent Appointments -->
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6>Recent Appointments</h6>
                                    <a href="#" class="btn btn-sm btn-primary">View All</a>
                                </div>
                                <div class="card-body">
                                    @if($hospital->appointments->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Patient</th>
                                                    <th>Type</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Result</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($hospital->appointments->sortByDesc('appointment_date')->take(5) as $appointment)
                                                <tr>
                                                    <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $appointment->type == 'test' ? 'info' : 'success' }}">
                                                            {{ ucfirst($appointment->type) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $appointment->status == 'approved' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'danger') }}">
                                                            {{ ucfirst($appointment->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($appointment->type == 'test' && $appointment->testResult)
                                                            <span class="badge bg-{{ $appointment->testResult->result == 'positive' ? 'danger' : 'success' }}">
                                                                {{ ucfirst($appointment->testResult->result) }}
                                                            </span>
                                                        @elseif($appointment->type == 'vaccination' && $appointment->vaccinationRecord)
                                                            <span class="badge bg-info">
                                                                Dose {{ $appointment->vaccinationRecord->dose_number }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">N/A</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                    <p class="text-muted">No appointment history found.</p>
                                    @endif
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