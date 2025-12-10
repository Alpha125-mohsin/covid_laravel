@extends('layouts.app')

@section('title', 'All Appointments')
@section('page-title', 'Appointments Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Appointments</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-calendar-check me-2"></i> All Appointments
            </h5>
            <div class="btn-group">
                <a href="{{ route('admin.appointments.pending') }}" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-clock me-1"></i> Pending
                </a>
                <a href="{{ route('admin.appointments.approved') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-check me-1"></i> Approved
                </a>
                <a href="{{ route('admin.appointments.rejected') }}" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-times me-1"></i> Rejected
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($appointments->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No appointments found.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Hospital</th>
                            <th>Type</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                        <tr>
                            <td>#{{ str_pad($appointment->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <a href="{{ route('admin.patients.show', $appointment->patient) }}">
                                    {{ $appointment->patient->name }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.hospitals.show', $appointment->hospital) }}">
                                    {{ $appointment->hospital->hospital_name }}
                                </a>
                            </td>
                            <td>
                                @if($appointment->appointment_type === 'test')
                                    <span class="badge bg-info">
                                        <i class="fas fa-virus me-1"></i> Test
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="fas fa-syringe me-1"></i> Vaccination
                                    </span>
                                    @if($appointment->vaccine)
                                        <br><small>{{ $appointment->vaccine->name }}</small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                {{ $appointment->appointment_date->format('d M, Y') }}
                                <br>
                                <small>{{ date('h:i A', strtotime($appointment->appointment_time)) }}</small>
                            </td>
                            <td>
                                @if($appointment->status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @elseif($appointment->status === 'approved')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i> Approved
                                    </span>
                                @elseif($appointment->status === 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i> Rejected
                                    </span>
                                @elseif($appointment->status === 'completed')
                                    <span class="badge bg-info">
                                        <i class="fas fa-check-circle me-1"></i> Completed
                                    </span>
                                @elseif($appointment->status === 'cancelled')
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-ban me-1"></i> Cancelled
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.appointments.show', $appointment) }}" 
                                   class="btn btn-sm btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($appointment->status === 'pending')
                                    <form action="{{ route('admin.appointments.approve', $appointment) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Approve this appointment?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.appointments.reject', $appointment) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Reject this appointment?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection