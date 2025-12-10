@extends('layouts.app')

@section('title', 'COVID Test Results')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hospital.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Test Results</li>
                    </ol>
                </div>
                <h4 class="page-title">COVID Test Results</h4>
            </div>
        </div>
    </div>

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
                                            <h5 class="text-muted mb-0">Total</h5>
                                            <h2 class="my-1">{{ $stats['total'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-primary rounded-circle">
                                                <i class="fas fa-vial"></i>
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
                                            <h2 class="my-1 text-warning">{{ $stats['pending'] }}</h2>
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
                                            <h5 class="text-muted mb-0">Negative</h5>
                                            <h2 class="my-1 text-success">{{ $stats['negative'] }}</h2>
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
                            <div class="card border-danger border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Positive</h5>
                                            <h2 class="my-1 text-danger">{{ $stats['positive'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger rounded-circle">
                                                <i class="fas fa-exclamation-circle"></i>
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
                                            <h5 class="text-muted mb-0">Inconclusive</h5>
                                            <h2 class="my-1 text-info">{{ $stats['inconclusive'] }}</h2>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info rounded-circle">
                                                <i class="fas fa-question-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-secondary border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-muted mb-0">Actions</h5>
                                            <a href="{{ route('hospital.appointments') }}" class="btn btn-primary btn-sm mt-1">
                                                <i class="fas fa-calendar-check"></i> View Appointments
                                            </a>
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

    @if($pendingTestAppointments->count() > 0)
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Pending Test Appointments</h4>
                    <p class="text-muted">Appointments waiting for test results</p>
                    
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Appointment Date</th>
                                    <th>Appointment Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingTestAppointments as $appointment)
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
                                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M, Y') }}</td>
                                    <td>{{ $appointment->appointment_time }}</td>
                                    <td>
                                        <a href="{{ route('hospital.test-results.create', $appointment) }}" 
                                           class="btn btn-primary btn-sm">
                                            <i class="fas fa-vial"></i> Record Test Result
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h4 class="header-title">Completed Test Results</h4>
                            <p class="text-muted">View and manage all COVID-19 test results</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('hospital.test-results.generate-report') }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-pdf"></i> Generate Report
                            </a>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('hospital.test-results') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by patient name, email..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="result" class="form-control">
                                    <option value="">All Results</option>
                                    <option value="positive" {{ request('result') == 'positive' ? 'selected' : '' }}>Positive</option>
                                    <option value="negative" {{ request('result') == 'negative' ? 'selected' : '' }}>Negative</option>
                                    <option value="inconclusive" {{ request('result') == 'inconclusive' ? 'selected' : '' }}>Inconclusive</option>
                                </select>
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
                                <a href="{{ route('hospital.test-results') }}" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Appointment Date</th>
                                    <th>Test Date</th>
                                    <th>Result</th>
                                    <th>Tested By</th>
                                    <th>Certificate</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testResults as $testResult)
                                <tr>
                                    <td>{{ $loop->iteration + (($testResults->currentPage() - 1) * $testResults->perPage()) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <div class="avatar-xs">
                                                    <span class="avatar-title bg-light rounded-circle">
                                                        {{ substr($testResult->patient->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $testResult->patient->name }}</h6>
                                                <small class="text-muted">{{ $testResult->patient->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($testResult->appointment)
                                            {{ \Carbon\Carbon::parse($testResult->appointment->appointment_date)->format('d M, Y') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($testResult->test_date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($testResult->result == 'positive')
                                            <span class="badge bg-danger">Positive</span>
                                        @elseif($testResult->result == 'negative')
                                            <span class="badge bg-success">Negative</span>
                                        @else
                                            <span class="badge bg-warning">Inconclusive</span>
                                        @endif
                                    </td>
                                    <td>{{ $testResult->tested_by }}</td>
                                    <td>
                                        @if($testResult->certificate_path)
                                            <a href="{{ route('hospital.test-results.download-certificate', $testResult) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Download Certificate">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">No certificate</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('hospital.test-results.edit', $testResult) }}" 
                                               class="btn btn-sm btn-primary" title="Edit Result">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('hospital.patients.show', $testResult->patient) }}" 
                                               class="btn btn-sm btn-info" title="View Patient">
                                                <i class="fas fa-user"></i>
                                            </a>
                                            @if($testResult->appointment)
                                            <a href="{{ route('hospital.appointments.show', $testResult->appointment) }}" 
                                               class="btn btn-sm btn-secondary" title="View Appointment">
                                                <i class="fas fa-calendar"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-5">
                                            <div class="text-center">
                                                <i class="fas fa-vial fa-3x text-muted mb-3"></i>
                                                <h4>No Test Results Found</h4>
                                                <p class="text-muted">Test results will appear here once they are recorded.</p>
                                                <a href="{{ route('hospital.appointments') }}" class="btn btn-primary">
                                                    <i class="fas fa-calendar-check"></i> View Appointments
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($testResults->hasPages())
                    <div class="mt-3">
                        {{ $testResults->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection