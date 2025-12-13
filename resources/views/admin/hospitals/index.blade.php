@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-hospital"></i> Hospitals Management</h4>
                        <div>
                            <a href="{{ route('admin.hospitals.export') }}" class="btn btn-success">
                                <i class="fas fa-download"></i> Export All
                            </a>
                            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHospitalModal">
                                <i class="fas fa-plus"></i> Add Hospital
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-filter"></i> Filter Hospitals</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.hospitals') }}" id="filterForm">
                                <div class="row">
                                    <!-- Search -->
                                    <div class="col-md-3">
                                        <div class="form-group mb-3">
                                            <label for="search" class="form-label">Search</label>
                                            <input type="text" name="search" id="search" class="form-control" 
                                                   value="{{ request('search') }}" placeholder="Hospital Name, License, Contact...">
                                        </div>
                                    </div>
                                    
                                    <!-- City -->
                                    <div class="col-md-2">
                                        <div class="form-group mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <select name="city" id="city" class="form-control">
                                                <option value="">All Cities</option>
                                                @foreach($cities ?? [] as $city)
                                                    @if($city)
                                                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                                        {{ $city }}
                                                    </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- State -->
                                    <div class="col-md-2">
                                        <div class="form-group mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <select name="state" id="state" class="form-control">
                                                <option value="">All States</option>
                                                @foreach($states ?? [] as $state)
                                                    @if($state)
                                                    <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                                                        {{ $state }}
                                                    </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Status -->
                                    <div class="col-md-2">
                                        <div class="form-group mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All Status</option>
                                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <!-- Date From -->
                                    <div class="col-md-3">
                                        <div class="form-group mb-3">
                                            <label for="from_date" class="form-label">From Date</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" 
                                                   value="{{ request('from_date') }}">
                                        </div>
                                    </div>
                                    
                                    <!-- Date To -->
                                    <div class="col-md-3">
                                        <div class="form-group mb-3">
                                            <label for="to_date" class="form-label">To Date</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" 
                                                   value="{{ request('to_date') }}">
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="col-md-6 d-flex align-items-end">
                                        <div class="form-group mb-3 w-100">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="fas fa-search"></i> Apply Filters
                                            </button>
                                            <a href="{{ route('admin.hospitals') }}" class="btn btn-secondary me-2">
                                                <i class="fas fa-times"></i> Clear Filters
                                            </a>
                                            <button type="button" class="btn btn-success" onclick="exportFilteredData()">
                                                <i class="fas fa-download"></i> Export Filtered
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Summary Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Hospitals</h5>
                                    <h3 class="mb-0">{{ \App\Models\Hospital::count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Approved</h5>
                                    <h3 class="mb-0">{{ \App\Models\Hospital::where('status', 'approved')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Pending</h5>
                                    <h3 class="mb-0">{{ \App\Models\Hospital::where('status', 'pending')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Rejected</h5>
                                    <h3 class="mb-0">{{ \App\Models\Hospital::where('status', 'rejected')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hospitals Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Hospital Name</th>
                                    <th>License Number</th>
                                    <th>Contact Person</th>
                                    <th>Phone</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hospitals as $hospital)
                                <tr>
                                    <td>{{ $hospital->id }}</td>
                                    <td>{{ $hospital->hospital_name }}</td>
                                    <td>{{ $hospital->license_number }}</td>
                                    <td>{{ $hospital->contact_person }}</td>
                                    <td>{{ $hospital->contact_phone }}</td>
                                    <td>{{ $hospital->city ?? 'N/A' }}</td>
                                    <td>{{ $hospital->state ?? 'N/A' }}</td>
                                    <td>
                                        @if($hospital->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($hospital->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($hospital->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($hospital->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $hospital->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.hospitals.show', $hospital) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.hospitals.edit', $hospital) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        @if($hospital->status == 'pending')
                                            <form action="{{ route('admin.hospitals.approve', $hospital) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this hospital?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('admin.hospitals.reject', $hospital) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this hospital?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">No hospitals found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($hospitals->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $hospitals->withQueryString()->links() }}
                    </div>
                    @endif
                    
                    <!-- Summary -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6>Summary</h6>
                        <p>
                            Total Hospitals: <strong>{{ $hospitals->total() }}</strong> | 
                            Showing: <strong>{{ $hospitals->count() }}</strong> | 
                            Approved: <strong>{{ \App\Models\Hospital::where('status', 'approved')->count() }}</strong> | 
                            This Page: <strong>{{ $hospitals->currentPage() }}/{{ $hospitals->lastPage() }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" aria-labelledby="addHospitalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addHospitalModalLabel">Add New Hospital</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.hospitals.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="hospital_name" class="form-label">Hospital Name *</label>
                                <input type="text" class="form-control" id="hospital_name" name="hospital_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="license_number" class="form-label">License Number *</label>
                                <input type="text" class="form-control" id="license_number" name="license_number" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="contact_person" class="form-label">Contact Person *</label>
                                <input type="text" class="form-control" id="contact_person" name="contact_person" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="contact_phone" class="form-label">Contact Phone *</label>
                                <input type="text" class="form-control" id="contact_phone" name="contact_phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="address" class="form-label">Address *</label>
                        <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="state" class="form-label">State *</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="pincode" class="form-label">Pincode *</label>
                                <input type="text" class="form-control" id="pincode" name="pincode" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="latitude" class="form-label">Latitude (Optional)</label>
                                <input type="text" class="form-control" id="latitude" name="latitude">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="longitude" class="form-label">Longitude (Optional)</label>
                                <input type="text" class="form-control" id="longitude" name="longitude">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Hospital</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Export -->
<script>
function exportFilteredData() {
    // Get current filter parameters
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    // Redirect to export URL with current filters
    // Use the correct admin route
    window.location.href = '{{ route("admin.hospitals.export") }}?' + params.toString();
}

// For the "Export All" button, use this link:
// <a href="{{ route('admin.hospitals.export') }}" class="btn btn-success">
</script>
@endsection