@extends('layouts.app')

@section('title', 'Vaccinations')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hospital.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Vaccinations</li>
                    </ol>
                </div>
                <h4 class="page-title">Vaccination Management</h4>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card border-primary border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Pending</h5>
                                            <h2 class="my-1">{{ $stats['pending_vaccinations'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-primary rounded-circle">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Completed</h5>
                                            <h2 class="my-1 text-success">{{ $stats['completed_vaccinations'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success rounded-circle">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">First Dose</h5>
                                            <h2 class="my-1 text-info">{{ $stats['first_dose'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info rounded-circle">
                                                <i class="fas fa-syringe"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Second Dose</h5>
                                            <h2 class="my-1 text-warning">{{ $stats['second_dose'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning rounded-circle">
                                                <i class="fas fa-syringe"></i>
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h4 class="header-title">Pending Vaccination Appointments</h4>
                            <p class="text-muted">Update vaccination status for approved appointments</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('hospital.vaccination-records') }}" class="btn btn-outline-primary">
                                <i class="fas fa-history"></i> View Vaccination Records
                            </a>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('hospital.vaccinations') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by patient name, email..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_from" class="form-control" 
                                       value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_to" class="form-control" 
                                       value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ route('hospital.vaccinations') }}" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    @if($appointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Appointment Date & Time</th>
                                    <th>Vaccine</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <div class="avatar-xs">
                                                    <span class="avatar-title bg-light rounded-circle">
                                                        {{ substr($appointment->patient->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $appointment->patient->name }}</h6>
                                                <small class="text-muted">{{ $appointment->patient->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M, Y') }}
                                        <br>
                                        <small class="text-muted">{{ $appointment->appointment_time }}</small>
                                    </td>
                                    <td>
                                        @if($appointment->vaccine)
                                            {{ $appointment->vaccine->name }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($appointment->vaccinationRecord)
                                            @if($appointment->vaccinationRecord->dose_number == 1)
                                                <span class="badge bg-info">First Dose Completed</span>
                                            @elseif($appointment->vaccinationRecord->dose_number == 2)
                                                <span class="badge bg-success">Second Dose Completed</span>
                                            @else
                                                <span class="badge bg-warning">Booster Dose Completed</span>
                                            @endif
                                        @else
                                            <span class="badge bg-primary">Pending Vaccination</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(!$appointment->vaccinationRecord)
                                            <button type="button" class="btn btn-primary btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#updateVaccinationModal{{ $appointment->id }}">
                                                <i class="fas fa-syringe"></i> Update
                                            </button>
                                            @endif
                                            <a href="{{ route('hospital.patients.show', $appointment->patient) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-user"></i>
                                            </a>
                                            <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                                               class="btn btn-secondary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>

                                        <!-- Update Vaccination Modal -->
                                        <div class="modal fade" id="updateVaccinationModal{{ $appointment->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Vaccination Status</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('hospital.vaccinations.update', $appointment) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Patient</label>
                                                                <input type="text" class="form-control" 
                                                                       value="{{ $appointment->patient->name }}" readonly>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Vaccine</label>
                                                                <input type="text" class="form-control" 
                                                                       value="{{ $appointment->vaccine ? $appointment->vaccine->name : 'Not specified' }}" readonly>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Vaccine Name <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="vaccine_name" 
                                                                       value="{{ $appointment->vaccine ? $appointment->vaccine->name : '' }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Dose Number <span class="text-danger">*</span></label>
                                                                <select class="form-control" name="dose_number" required>
                                                                    <option value="1">First Dose</option>
                                                                    <option value="2">Second Dose</option>
                                                                    <option value="3">Booster Dose</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Batch Number <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="batch_number" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Administered By <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="administered_by" 
                                                                       value="{{ auth()->user()->name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Notes (Optional)</label>
                                                                <textarea class="form-control" name="notes" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update Vaccination</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($appointments->hasPages())
                    <div class="mt-3">
                        {{ $appointments->links() }}
                    </div>
                    @endif
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                        <h4>No Vaccination Appointments Found</h4>
                        <p class="text-muted">Approved vaccination appointments will appear here.</p>
                        <a href="{{ route('hospital.appointments') }}" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> View Appointments
                        </a>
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
        // Initialize date pickers
        $('input[type="date"]').flatpickr({
            dateFormat: "Y-m-d",
        });
    });
</script>
@endsection