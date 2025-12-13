<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter"></i> Filter Patients</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.patients') }}" id="filterForm">
            <div class="row">
                <!-- Search -->
                <div class="col-md-3">
                    <div class="form-group mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               value="{{ request('search') }}" placeholder="Name, Email, Phone...">
                    </div>
                </div>
                
                <!-- City -->
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <label for="city" class="form-label">City</label>
                        <select name="city" id="city" class="form-control">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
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
                            @foreach($states as $state)
                                <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Gender -->
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="">All Genders</option>
                            <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ request('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                </div>
                
                <!-- Status -->
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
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
                        <a href="{{ route('admin.patients') }}" class="btn btn-secondary me-2">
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

<script>
function exportFilteredData() {
    // Get current filter parameters
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    // Redirect to export URL with current filters
    window.location.href = '{{ route("admin.patients.export") }}?' + params.toString();
}
</script>