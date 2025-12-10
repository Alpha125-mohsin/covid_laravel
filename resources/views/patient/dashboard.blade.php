@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Patient Dashboard</h4>
                    <div class="card-tools">
                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-hospital"></i> Book New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-calendar"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Appointments</span>
                                    <span class="info-box-number">{{ $stats['total_appointments'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Pending</span>
                                    <span class="info-box-number">{{ $stats['pending_appointments'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Approved</span>
                                    <span class="info-box-number">{{ $stats['approved_appointments'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-primary">
                                <span class="info-box-icon"><i class="fas fa-syringe"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Vaccine Doses</span>
                                    <span class="info-box-number">{{ $stats['total_vaccine_doses'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Appointments -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title">Upcoming Appointments</h5>
                        </div>
                        <div class="card-body">
                            @if($upcomingAppointments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Hospital</th>
                                                <th>Type</th>
                                                <th>Vaccine</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($upcomingAppointments as $appointment)
                                                <tr>
                                                    <td>{{ $appointment->appointment_date->format('d M, Y') }}</td>
                                                    <td>{{ $appointment->hospital->hospital_name }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $appointment->type == 'test' ? 'warning' : 'success' }}">
                                                            {{ ucfirst($appointment->type) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $appointment->vaccine->name ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $appointment->status == 'approved' ? 'success' : 'info' }}">
                                                            {{ ucfirst($appointment->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                                           class="btn btn-info btn-sm">View</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">No upcoming appointments.</p>
                                <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                                    Book Your First Appointment
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Test Results -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title">Recent Test Results</h5>
                        </div>
                        <div class="card-body">
                            @if($recentTestResults->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Test Date</th>
                                                <th>Hospital</th>
                                                <th>Result</th>
                                                <th>Tested By</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentTestResults as $result)
                                                <tr>
                                                    <td>{{ $result->test_date->format('d M, Y') }}</td>
                                                    <td>{{ $result->appointment->hospital->hospital_name }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $result->result == 'positive' ? 'danger' : 'success' }}">
                                                            {{ ucfirst($result->result) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $result->tested_by }}</td>
                                                    <td>
                                                        <a href="{{ route('patient.test-results.show', $result->id) }}" 
                                                           class="btn btn-info btn-sm">View</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">No test results yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection