@extends('layouts.admin')

@section('title', 'Pending Appointments')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Pending Appointments - Awaiting Approval</h5>
                    <div class="btn-group">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-list"></i> View
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item active" href="{{ route('admin.appointments.pending') }}">Pending</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.approved') }}">Approved</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.rejected') }}">Rejected</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.bookings') }}">All Bookings</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Hospital</th>
                                    <th>Appointment Details</th>
                                    <th>Type</th>
                                    <th>Requested On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointments as $appointment)
                                <tr>
                                    <td>#{{ $appointment->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-primary rounded-circle">
                                                    {{ substr($appointment->patient->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $appointment->patient->name }}</h6>
                                                <small class="text-muted">{{ $appointment->patient->phone ?? 'No Phone' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $appointment->hospital->hospital_name }}</strong><br>
                                        <small class="text-muted">{{ $appointment->hospital->city }}</small>
                                    </td>
                                    <td>
                                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}<br>
                                        <strong>Time:</strong> {{ $appointment->appointment_time }}<br>
                                        @if($appointment->vaccine)
                                            <strong>Vaccine:</strong> {{ $appointment->vaccine->name }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->type == 'test' ? 'info' : 'success' }}">
                                            {{ ucfirst($appointment->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $appointment->created_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.appointments.show', $appointment->id) }}" 
                                               class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Approve Button -->
                                            <form action="{{ route('admin.appointments.approve', $appointment->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Approve"
                                                        onclick="return confirm('Are you sure you want to approve this appointment?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button with Modal -->
                                            <button type="button" class="btn btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $appointment->id }}"
                                                    title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        
                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal{{ $appointment->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.appointments.reject', $appointment->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Reject Appointment #{{ $appointment->id }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Appointment Details:</p>
                                                            <ul>
                                                                <li><strong>Patient:</strong> {{ $appointment->patient->name }}</li>
                                                                <li><strong>Hospital:</strong> {{ $appointment->hospital->hospital_name }}</li>
                                                                <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</li>
                                                                <li><strong>Type:</strong> {{ ucfirst($appointment->type) }}</li>
                                                            </ul>
                                                            <div class="mb-3">
                                                                <label class="form-label">Reason for Rejection (Optional)</label>
                                                                <textarea name="rejection_reason" class="form-control" rows="3" 
                                                                          placeholder="Enter reason for rejection..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Reject Appointment</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                                            <h5>No Pending Appointments</h5>
                                            <p class="text-muted">All appointments have been processed.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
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

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="GET" action="{{ route('admin.appointments.pending') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Appointments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Appointment Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="test" {{ request('type') == 'test' ? 'selected' : '' }}>COVID Test</option>
                            <option value="vaccination" {{ request('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hospital</label>
                        <select name="hospital_id" class="form-select">
                            <option value="">All Hospitals</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{ $hospital->id }}" {{ request('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                    {{ $hospital->hospital_name }} - {{ $hospital->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Appointment From</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Appointment To</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('admin.appointments.pending') }}" class="btn btn-light">Clear Filters</a>
                    <button type="submit" class="btn btn-primary">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-sm {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-title {
        font-size: 14px;
        font-weight: 600;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endpush