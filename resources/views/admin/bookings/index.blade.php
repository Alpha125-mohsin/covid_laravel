@extends('layouts.admin')

@section('title', 'All Bookings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>All Bookings</h5>
                    <div class="btn-group">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-list"></i> View By Status
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.pending') }}">
                                    <i class="fas fa-clock text-warning"></i> Pending Approvals
                                    @php
                                        $pendingCount = \App\Models\Appointment::where('status', 'pending')->count();
                                    @endphp
                                    @if($pendingCount > 0)
                                        <span class="badge bg-danger float-end">{{ $pendingCount }}</span>
                                    @endif
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.approved') }}">
                                    <i class="fas fa-check text-success"></i> Approved
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.appointments.rejected') }}">
                                    <i class="fas fa-times text-danger"></i> Rejected
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.bookings') }}">
                                    <i class="fas fa-list"></i> All Bookings
                                </a></li>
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

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Hospital</th>
                                    <th>Appointment Details</th>
                                    <th>Type</th>
                                    <th>Status</th>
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
                                    <td>
                                        @php
                                            $statusClass = '';
                                            switch($appointment->status) {
                                                case 'pending': $statusClass = 'warning'; break;
                                                case 'approved': $statusClass = 'success'; break;
                                                case 'rejected': $statusClass = 'danger'; break;
                                                case 'completed': $statusClass = 'info'; break;
                                                default: $statusClass = 'secondary';
                                            }
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.appointments.show', $appointment->id) }}" 
                                               class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($appointment->status == 'pending')
                                            <!-- Approve Button -->
                                            <form action="{{ route('admin.appointments.approve', $appointment->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Approve"
                                                        onclick="return confirm('Approve this appointment?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button -->
                                            <button type="button" class="btn btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $appointment->id }}"
                                                    title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            
                                            <!-- Reject Modal -->
                                            <div class="modal fade" id="rejectModal{{ $appointment->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('admin.appointments.reject', $appointment->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Reject Appointment</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Reason for Rejection</label>
                                                                    <textarea name="rejection_reason" class="form-control" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-danger">Reject</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                                            <h5>No Bookings Found</h5>
                                            <p class="text-muted">No appointments have been booked yet.</p>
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
                            Showing {{ $appointments->firstItem() }} to {{ $appointments->lastItem() }} of {{ $appointments->total() }} bookings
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
            <form method="GET" action="{{ route('admin.bookings') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Bookings</h5>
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
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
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
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-light">Clear Filters</a>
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
    .badge {
        font-size: 0.8em;
        padding: 0.4em 0.8em;
    }
</style>
@endpush