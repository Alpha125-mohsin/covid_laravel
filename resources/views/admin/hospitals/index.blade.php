@extends('layouts.admin')

@section('title', 'Hospital Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Hospital Management</h5>
                    <div class="btn-group">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="#" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> Export
                        </a>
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
                        <table class="table table-hover datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Hospital Name</th>
                                    <th>Contact Person</th>
                                    <th>License Number</th>
                                    <th>City/State</th>
                                    <th>Appointments</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hospitals as $hospital)
                                <tr>
                                    <td>#{{ $hospital->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-primary rounded-circle">
                                                    {{ substr($hospital->hospital_name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $hospital->hospital_name }}</h6>
                                                <small class="text-muted">{{ $hospital->user->email ?? 'No email' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $hospital->contact_person }}</strong>
                                            <div class="text-muted">{{ $hospital->contact_phone }}</div>
                                        </div>
                                    </td>
                                    <td>{{ $hospital->license_number }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $hospital->city }}, {{ $hospital->state }}</strong>
                                            <div class="text-muted">{{ $hospital->pincode }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $hospital->appointments_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @php
                                        $statusClass = '';
                                        $statusText = '';
                                        switch($hospital->status) {
                                        case 'pending':
                                        $statusClass = 'warning';
                                        $statusText = 'Pending';
                                        break;
                                        case 'approved':
                                        $statusClass = 'success';
                                        $statusText = 'Approved';
                                        break;
                                        case 'rejected':
                                        $statusClass = 'danger';
                                        $statusText = 'Rejected';
                                        break;
                                        default:
                                        $statusClass = 'secondary';
                                        $statusText = ucfirst($hospital->status);
                                        }
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.hospitals.show', $hospital->id) }}"
                                                class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-warning" title="Edit" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $hospital->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- Status Update Form -->
                                            <form action="{{ route('admin.hospitals.update-status', $hospital->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to change the status?')">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $hospital->status == 'approved' ? 'rejected' : 'approved' }}">
                                                <button type="submit" class="btn btn-{{ $hospital->status == 'approved' ? 'danger' : 'success' }}"
                                                    title="{{ $hospital->status == 'approved' ? 'Reject' : 'Approve' }}">
                                                    <i class="fas fa-{{ $hospital->status == 'approved' ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Edit Modal -->
                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal{{ $hospital->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.hospitals.update', $hospital->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Hospital: {{ $hospital->hospital_name }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Hospital Name *</label>
                                                                <input type="text" class="form-control" name="hospital_name"
                                                                    value="{{ $hospital->hospital_name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">License Number *</label>
                                                                <input type="text" class="form-control" name="license_number"
                                                                    value="{{ $hospital->license_number }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Contact Person *</label>
                                                                <input type="text" class="form-control" name="contact_person"
                                                                    value="{{ $hospital->contact_person }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Contact Phone *</label>
                                                                <input type="tel" class="form-control" name="contact_phone"
                                                                    value="{{ $hospital->contact_phone }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Address *</label>
                                                                <textarea class="form-control" name="address" rows="2" required>{{ $hospital->address }}</textarea>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label">City *</label>
                                                                    <input type="text" class="form-control" name="city"
                                                                        value="{{ $hospital->city }}" required>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label">State *</label>
                                                                    <input type="text" class="form-control" name="state"
                                                                        value="{{ $hospital->state }}" required>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Pincode *</label>
                                                                <input type="text" class="form-control" name="pincode"
                                                                    value="{{ $hospital->pincode }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-hospital fa-3x text-muted mb-3"></i>
                                            <h5>No Hospitals Found</h5>
                                            <p class="text-muted">No hospitals have registered yet.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($hospitals->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $hospitals->firstItem() }} to {{ $hospitals->lastItem() }} of {{ $hospitals->total() }} hospitals
                        </div>
                        <div>
                            {{ $hospitals->links() }}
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
            <form method="GET" action="{{ route('admin.hospitals') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Hospitals</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="Enter city">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" placeholder="Enter state">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

    .table td,
    .table th {
        vertical-align: middle;
    }

    .badge {
        font-size: 0.8em;
        padding: 0.4em 0.8em;
    }
</style>
@endpush