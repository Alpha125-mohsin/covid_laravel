@extends('layouts.admin')

@section('title', 'Rejected Appointments')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Rejected Appointments</h5>
                    <div class="btn-group">
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-list"></i> View
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.pending') }}">Pending</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.approved') }}">Approved</a></li>
                                <li><a class="dropdown-item active" href="{{ route('admin.appointments.rejected') }}">Rejected</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.bookings') }}">All Bookings</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Hospital</th>
                                    <th>Appointment Details</th>
                                    <th>Rejection Reason</th>
                                    <th>Rejected On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointments as $appointment)
                                <tr>
                                    <td>#{{ $appointment->id }}</td>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->hospital->hospital_name }}</td>
                                    <td>
                                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}<br>
                                        <strong>Type:</strong> {{ ucfirst($appointment->type) }}
                                    </td>
                                    <td>{{ $appointment->rejection_reason ?? 'No reason provided' }}</td>
                                    <td>{{ $appointment->updated_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <a href="{{ route('admin.appointments.show', $appointment->id) }}" 
                                           class="btn btn-info btn-sm" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No rejected appointments found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($appointments->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $appointments->firstItem() }} to {{ $appointments->lastItem() }} of {{ $appointments->total() }} appointments
                        </div>
                        <div>
                            {{ $appointments->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection