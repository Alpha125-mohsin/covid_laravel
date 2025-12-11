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

    <!-- Action Buttons -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Quick Actions</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('hospital.appointments') }}" class="btn btn-primary">
                                <i class="fas fa-calendar-check"></i> View All Appointments
                            </a>
                            @if(!$allVaccinationAppointments || $allVaccinationAppointments->count() == 0)
                            <a href="{{ route('hospital.vaccinations.generate-sample') }}" class="btn btn-success ms-2">

                                <i class="fas fa-magic"></i> Generate Sample Data
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="card border-primary border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Total Appointments</h5>
                                            <h2 class="my-1">{{ $allVaccinationAppointments->count() }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-primary rounded-circle">
                                                <i class="fas fa-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-warning border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Pending</h5>
                                            <h2 class="my-1 text-warning">{{ $stats['pending_vaccinations'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning rounded-circle">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                        <div class="col-md-2">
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
                        <div class="col-md-2">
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
                        <div class="col-md-2">
                            <div class="card border-danger border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Booster</h5>
                                            <h2 class="my-1 text-danger">{{ $stats['booster'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger rounded-circle">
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

    <!-- Pending Vaccination Appointments -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-3">
                        <i class="fas fa-clock text-warning me-2"></i>
                        Pending Vaccination Appointments
                        <span class="badge bg-warning ms-2">{{ $pendingVaccinationAppointments->count() }}</span>
                    </h4>
                    
                    @if($pendingVaccinationAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Appointment Date & Time</th>
                                    <th>Vaccine Requested</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingVaccinationAppointments as $appointment)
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
                                            <span class="badge bg-info">{{ $appointment->vaccine->name }}</span>
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">Approved (Pending Vaccination)</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#updateVaccinationModal{{ $appointment->id }}">
                                            <i class="fas fa-syringe"></i> Administer Vaccine
                                        </button>

                                        <!-- Update Vaccination Modal -->
                                        <div class="modal fade" id="updateVaccinationModal{{ $appointment->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Administer Vaccine</h5>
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
                                                                <label class="form-label">Vaccine Name <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="vaccine_name" 
                                                                       value="{{ $appointment->vaccine ? $appointment->vaccine->name : 'Covishield' }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Dose Number <span class="text-danger">*</span></label>
                                                                <select class="form-control" name="dose_number" required>
                                                                    <option value="1">First Dose</option>
                                                                    <option value="2">Second Dose</option>
                                                                    <option value="3">Booster Dose</option>
                                                                </select>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Batch Number <span class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control" name="batch_number" 
                                                                               value="BATCH-{{ rand(1000, 9999) }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Vaccination Date <span class="text-danger">*</span></label>
                                                                        <input type="date" class="form-control" name="vaccination_date" 
                                                                               value="{{ date('Y-m-d') }}" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Administered By <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="administered_by" 
                                                                       value="{{ auth()->user()->name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Notes (Optional)</label>
                                                                <textarea class="form-control" name="notes" rows="3" placeholder="Any observations or side effects..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Record Vaccination</button>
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
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                        <h5>No Pending Vaccination Appointments</h5>
                        <p class="text-muted">When patients book vaccination appointments and they are approved, they will appear here.</p>
                        <a href="{{ route('hospital.appointments') }}" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> View Appointments
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Vaccination Records -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h4 class="header-title">
                                <i class="fas fa-history text-success me-2"></i>
                                Vaccination Records
                            </h4>
                            <p class="text-muted">All vaccination records in the system</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('hospital.vaccination-records.generate-report') }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-pdf"></i> Generate Report
                            </a>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('hospital.vaccinations') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by patient name..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="vaccine_name" class="form-control" 
                                       placeholder="Vaccine name" 
                                       value="{{ request('vaccine_name') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_from" class="form-control" 
                                       value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_to" class="form-control" 
                                       value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ route('hospital.vaccinations') }}" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    @if($vaccinationRecords->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Vaccine</th>
                                    <th>Dose</th>
                                    <th>Vaccination Date</th>
                                    <th>Batch Number</th>
                                    <th>Administered By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vaccinationRecords as $record)
                                <tr>
                                    <td>{{ $loop->iteration + (($vaccinationRecords->currentPage() - 1) * $vaccinationRecords->perPage()) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <div class="avatar-xs">
                                                    <span class="avatar-title bg-light rounded-circle">
                                                        {{ substr($record->appointment->patient->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $record->appointment->patient->name }}</h6>
                                                <small class="text-muted">{{ $record->appointment->patient->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $record->vaccine_name }}</span>
                                    </td>
                                    <td>
                                        @if($record->dose_number == 1)
                                            <span class="badge bg-primary">First Dose</span>
                                        @elseif($record->dose_number == 2)
                                            <span class="badge bg-success">Second Dose</span>
                                        @else
                                            <span class="badge bg-warning">Booster (Dose {{ $record->dose_number }})</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($record->vaccination_date)->format('d M, Y') }}</td>
                                    <td><code>{{ $record->batch_number }}</code></td>
                                    <td>{{ $record->administered_by }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('hospital.patients.show', $record->appointment->patient) }}" 
                                               class="btn btn-sm btn-info" title="View Patient">
                                                <i class="fas fa-user"></i>
                                            </a>
                                            <a href="{{ route('hospital.appointments.show', $record->appointment) }}" 
                                               class="btn btn-sm btn-secondary" title="View Appointment">
                                                <i class="fas fa-calendar"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editVaccinationModal{{ $record->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>

                                        <!-- Edit Vaccination Modal -->
                                        <div class="modal fade" id="editVaccinationModal{{ $record->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Vaccination Record</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('hospital.vaccinations.update', $record->appointment) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Vaccine Name</label>
                                                                <input type="text" class="form-control" name="vaccine_name" 
                                                                       value="{{ $record->vaccine_name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Dose Number</label>
                                                                <select class="form-control" name="dose_number" required>
                                                                    <option value="1" {{ $record->dose_number == 1 ? 'selected' : '' }}>First Dose</option>
                                                                    <option value="2" {{ $record->dose_number == 2 ? 'selected' : '' }}>Second Dose</option>
                                                                    <option value="3" {{ $record->dose_number == 3 ? 'selected' : '' }}>Booster Dose</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Batch Number</label>
                                                                <input type="text" class="form-control" name="batch_number" 
                                                                       value="{{ $record->batch_number }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Vaccination Date</label>
                                                                <input type="date" class="form-control" name="vaccination_date" 
                                                                       value="{{ $record->vaccination_date->format('Y-m-d') }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Administered By</label>
                                                                <input type="text" class="form-control" name="administered_by" 
                                                                       value="{{ $record->administered_by }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Notes</label>
                                                                <textarea class="form-control" name="notes" rows="3">{{ $record->notes }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update Record</button>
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

                    @if($vaccinationRecords->hasPages())
                    <div class="mt-3">
                        {{ $vaccinationRecords->links() }}
                    </div>
                    @endif
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                        <h4>No Vaccination Records Found</h4>
                        <p class="text-muted mb-4">Start by administering vaccines to pending appointments above.</p>
                        
                        @if($allVaccinationAppointments->count() == 0)
                        <div class="alert alert-info">
                            <h5><i class="fas fa-lightbulb me-2"></i> Quick Start Guide</h5>
                            <p>To get started with vaccinations:</p>
                            <ol class="text-start">
                                <li>Patients must book vaccination appointments</li>
                                <li>Approve those appointments from the Appointments page</li>
                                <li>They will appear in "Pending Vaccination Appointments" above</li>
                                <li>Click "Administer Vaccine" to create vaccination records</li>
                            </ol>
                            <a href="{{ route('hospital.vaccinations.generate-sample') }}" class="btn btn-success">
                                <i class="fas fa-magic me-2"></i> Generate Sample Data
                            </a>
                        </div>
                        @endif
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