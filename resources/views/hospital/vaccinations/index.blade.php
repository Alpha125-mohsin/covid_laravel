@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vaccination Management</h4>
                    <div class="card-tools">
                        <form method="GET" action="{{ route('hospital.vaccinations') }}" class="form-inline">
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <input type="text" name="search" class="form-control float-right" 
                                       placeholder="Search by patient name, email..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Vaccine</th>
                                    <th>Appointment Date</th>
                                    <th>Dose Number</th>
                                    <th>Vaccination Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointments as $appointment)
                                    <tr>
                                        <td>{{ $loop->iteration + (($appointments->currentPage() - 1) * $appointments->perPage()) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($appointment->patient->name) }}&background=28a745&color=fff&size=32" 
                                                         class="rounded-circle" alt="Patient Avatar">
                                                </div>
                                                <div>
                                                    <strong>{{ $appointment->patient->name }}</strong><br>
                                                    <small class="text-muted">{{ $appointment->patient->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($appointment->vaccine)
                                                <span class="badge badge-info">{{ $appointment->vaccine->name }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $appointment->appointment_date->format('d M, Y') }}</td>
                                        <td>
                                            @if($appointment->vaccinationRecord)
                                                <span class="badge badge-primary">Dose {{ $appointment->vaccinationRecord->dose_number }}</span>
                                            @else
                                                <span class="badge badge-secondary">Not given</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($appointment->vaccinationRecord)
                                                {{ $appointment->vaccinationRecord->vaccination_date->format('d M, Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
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
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('hospital.appointments.show', $appointment->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Appointment">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($appointment->vaccinationRecord)
                                                    <a href="#" class="btn btn-success btn-sm" title="Vaccination Recorded">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('hospital.vaccinations.create', $appointment->id) }}" 
                                                       class="btn btn-primary btn-sm" title="Record Vaccination">
                                                        <i class="fas fa-syringe"></i> Record
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                                                <h5>No Vaccination Appointments Found</h5>
                                                <p class="text-muted">Approved vaccination appointments will appear here.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($appointments->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $appointments->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endsection