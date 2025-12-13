@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ ucfirst($report_type) }} Report - {{ $period }}</h4>
                </div>
                <div class="card-body">
                    <!-- Report Actions -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.reports.generate') }}?report_type={{ $report_type }}&period={{ $period }}&export_format=excel" 
                                   class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export to Excel
                                </a>
                                <a href="{{ route('admin.reports.generate') }}?report_type={{ $report_type }}&period={{ $period }}&export_format=pdf" 
                                   class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Export to PDF
                                </a>
                                <a href="{{ route('admin.reports') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Reports
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Report Data -->
                    <div class="table-responsive">
                        @if($report_type == 'patients')
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Registration Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report_data as $patient)
                                    <tr>
                                        <td>{{ $patient->id }}</td>
                                        <td>{{ $patient->name }}</td>
                                        <td>{{ $patient->email }}</td>
                                        <td>{{ $patient->phone }}</td>
                                        <td>{{ $patient->address }}</td>
                                        <td>{{ $patient->city }}</td>
                                        <td>{{ $patient->state }}</td>
                                        <td>{{ $patient->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        @elseif($report_type == 'hospitals')
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Hospital Name</th>
                                        <th>License Number</th>
                                        <th>Contact Person</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Status</th>
                                        <th>Registration Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report_data as $hospital)
                                    <tr>
                                        <td>{{ $hospital->id }}</td>
                                        <td>{{ $hospital->hospital_name }}</td>
                                        <td>{{ $hospital->license_number }}</td>
                                        <td>{{ $hospital->contact_person }}</td>
                                        <td>{{ $hospital->contact_phone }}</td>
                                        <td>{{ $hospital->address }}</td>
                                        <td>{{ $hospital->city }}</td>
                                        <td>{{ $hospital->state }}</td>
                                        <td>
                                            <span class="badge bg-{{ $hospital->status == 'approved' ? 'success' : ($hospital->status == 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($hospital->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $hospital->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        @elseif($report_type == 'appointments')
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Patient</th>
                                        <th>Hospital</th>
                                        <th>Type</th>
                                        <th>Vaccine</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report_data as $appointment)
                                    <tr>
                                        <td>{{ $appointment->id }}</td>
                                        <td>{{ $appointment->patient->name }}</td>
                                        <td>{{ $appointment->hospital->hospital_name }}</td>
                                        <td>{{ ucfirst($appointment->type) }}</td>
                                        <td>{{ $appointment->vaccine ? $appointment->vaccine->name : 'N/A' }}</td>
                                        <td>{{ $appointment->appointment_date }}</td>
                                        <td>{{ $appointment->appointment_time }}</td>
                                        <td>
                                            <span class="badge bg-{{ $appointment->status == 'approved' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $appointment->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        @elseif($report_type == 'tests')
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Patient</th>
                                        <th>Hospital</th>
                                        <th>Result</th>
                                        <th>Test Date</th>
                                        <th>Tested By</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report_data as $test)
                                    <tr>
                                        <td>{{ $test->id }}</td>
                                        <td>{{ $test->patient->name }}</td>
                                        <td>{{ $test->appointment->hospital->hospital_name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $test->result == 'negative' ? 'success' : ($test->result == 'positive' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($test->result) }}
                                            </span>
                                        </td>
                                        <td>{{ $test->test_date }}</td>
                                        <td>{{ $test->tested_by }}</td>
                                        <td>{{ $test->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        @elseif($report_type == 'vaccinations')
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Patient</th>
                                        <th>Hospital</th>
                                        <th>Vaccine</th>
                                        <th>Dose Number</th>
                                        <th>Batch Number</th>
                                        <th>Vaccination Date</th>
                                        <th>Administered By</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report_data as $vaccination)
                                    <tr>
                                        <td>{{ $vaccination->id }}</td>
                                        <td>{{ $vaccination->patient->name }}</td>
                                        <td>{{ $vaccination->appointment->hospital->hospital_name }}</td>
                                        <td>{{ $vaccination->vaccine_name }}</td>
                                        <td>{{ $vaccination->dose_number }}</td>
                                        <td>{{ $vaccination->batch_number }}</td>
                                        <td>{{ $vaccination->vaccination_date }}</td>
                                        <td>{{ $vaccination->administered_by }}</td>
                                        <td>{{ $vaccination->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        @endif
                    </div>
                    
                    <!-- Summary -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h5>Report Summary</h5>
                        <p>
                            Report Type: <strong>{{ ucfirst($report_type) }}</strong><br>
                            Period: <strong>{{ ucfirst($period) }}</strong><br>
                            Total Records: <strong>{{ count($report_data) }}</strong><br>
                            Generated On: <strong>{{ now()->format('Y-m-d H:i:s') }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection