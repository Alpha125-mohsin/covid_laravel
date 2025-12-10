@extends('layouts.app')

@section('title', 'Vaccination Records')
@section('page-title', 'My Vaccination Records')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Vaccination Records</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-gradient-info text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-shield-virus me-2"></i> Vaccination Records
            </h5>
            <span class="badge bg-light text-dark">
                {{ $records->total() }} {{ Str::plural('record', $records->total()) }}
            </span>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-filter me-2"></i> Filter Records
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('patient.vaccination-records') }}">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="vaccine_id" class="form-label">Vaccine Type</label>
                            <select name="vaccine_id" id="vaccine_id" class="form-control">
                                <option value="">All Vaccines</option>
                                @php
                                    // Get unique vaccines from existing records
                                    $userVaccines = Auth::user()->vaccinationRecords()
                                        ->with('appointment.vaccine')
                                        ->get()
                                        ->pluck('appointment.vaccine')
                                        ->filter()
                                        ->unique('id');
                                @endphp
                                @foreach($userVaccines as $vaccine)
                                    <option value="{{ $vaccine->id }}" {{ request('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                        {{ $vaccine->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label for="dose_number" class="form-label">Dose Number</label>
                            <select name="dose_number" id="dose_number" class="form-control">
                                <option value="">All Doses</option>
                                <option value="1" {{ request('dose_number') == '1' ? 'selected' : '' }}>Dose 1</option>
                                <option value="2" {{ request('dose_number') == '2' ? 'selected' : '' }}>Dose 2</option>
                                <option value="3" {{ request('dose_number') == '3' ? 'selected' : '' }}>Booster</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" name="date_from" id="date_from" 
                                   class="form-control" 
                                   value="{{ request('date_from') }}">
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" name="date_to" id="date_to" 
                                   class="form-control" 
                                   value="{{ request('date_to') }}">
                        </div>
                        
                        <div class="col-md-1 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($records->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-shield-virus fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">No Vaccination Records Found</h4>
                <p class="text-muted mb-4">You haven't received any vaccinations yet.</p>
                <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-plus me-2"></i> Book Vaccination Appointment
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vaccine</th>
                            <th>Hospital</th>
                            <th>Dose</th>
                            <th>Date</th>
                            <th>Batch No.</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                        <tr>
                            <td>{{ $loop->iteration + (($records->currentPage() - 1) * $records->perPage()) }}</td>
                            <td>
                                @if($record->appointment->vaccine)
                                    <strong>{{ $record->appointment->vaccine->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $record->appointment->vaccine->manufacturer }}</small>
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </td>
                            <td>
                                {{ $record->appointment->hospital->hospital_name }}
                                <br>
                                <small class="text-muted">{{ $record->appointment->hospital->city }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info px-3 py-2">
                                    Dose {{ $record->dose_number }}
                                </span>
                            </td>
                            <td>
                                {{ $record->vaccination_date->format('d M, Y') }}
                                <br>
                                <small class="text-muted">{{ $record->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <code>{{ $record->batch_number ?? 'N/A' }}</code>
                            </td>
                            <td>
                                <a href="{{ route('patient.vaccination-records.show', $record) }}" 
                                   class="btn btn-sm btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                @if($record->certificate_path)
                                    <a href="{{ route('patient.vaccination-records.download', $record) }}" 
                                       class="btn btn-sm btn-success" title="Download Certificate">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled title="Certificate not available">
                                        <i class="fas fa-download"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $records->appends(request()->query())->links() }}
            </div>
            
            <!-- Vaccination Summary -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i> Vaccination Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h3>{{ $records->total() }}</h3>
                                    <p class="mb-0">Total Doses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h3>
                                        @php
                                            $uniqueVaccines = $records->pluck('appointment.vaccine_id')->filter()->unique()->count();
                                        @endphp
                                        {{ $uniqueVaccines }}
                                    </h3>
                                    <p class="mb-0">Vaccine Types</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h3>
                                        @php
                                            $firstDose = $records->where('dose_number', 1)->count();
                                        @endphp
                                        {{ $firstDose }}
                                    </h3>
                                    <p class="mb-0">First Doses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h3>
                                        @php
                                            $secondDose = $records->where('dose_number', 2)->count();
                                        @endphp
                                        {{ $secondDose }}
                                    </h3>
                                    <p class="mb-0">Second Doses</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set max date for date_to to today
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        const dateTo = document.getElementById('date_to');
        if (dateTo && !dateTo.value) {
            dateTo.value = today;
        }
        
        // Set min date for date_from based on date_to
        const dateFrom = document.getElementById('date_from');
        if (dateFrom && dateTo) {
            dateTo.addEventListener('change', function() {
                if (this.value && dateFrom.value > this.value) {
                    dateFrom.value = this.value;
                }
            });
        }
    });
</script>
@endpush