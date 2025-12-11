{{-- resources/views/patient/hospitals/search.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-search"></i> Search Hospitals for COVID-19 Test / Vaccination
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('patient.hospitals.search') }}" id="searchForm">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" 
                                                   name="city" 
                                                   id="city" 
                                                   class="form-control" 
                                                   value="{{ old('city', request('city')) }}" 
                                                   placeholder="Enter city name"
                                                   list="cityList">
                                            <datalist id="cityList">
                                                @foreach($cities as $city)
                                                    <option value="{{ $city }}">
                                                @endforeach
                                            </datalist>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="hospital_name">Hospital Name</label>
                                            <input type="text" 
                                                   name="hospital_name" 
                                                   id="hospital_name" 
                                                   class="form-control" 
                                                   value="{{ old('hospital_name', request('hospital_name')) }}" 
                                                   placeholder="Search hospital name">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="service_type">Service Type</label>
                                            <select name="service_type" id="service_type" class="form-control">
                                                <option value="">All Services</option>
                                                <option value="test" {{ old('service_type', request('service_type')) == 'test' ? 'selected' : '' }}>
                                                    COVID-19 Test
                                                </option>
                                                <option value="vaccination" {{ old('service_type', request('service_type')) == 'vaccination' ? 'selected' : '' }}>
                                                    Vaccination
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="state">State (Optional)</label>
                                            <input type="text" 
                                                   name="state" 
                                                   id="state" 
                                                   class="form-control" 
                                                   value="{{ old('state', request('state')) }}" 
                                                   placeholder="Enter state">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Search Hospitals
                                        </button>
                                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i> Clear Filters
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search Results -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                Search Results 
                                @if(request()->anyFilled(['city', 'hospital_name', 'service_type', 'state']))
                                    <small class="text-muted">
                                        (Filtered by: 
                                        @if(request('city'))
                                            City: {{ request('city') }}, 
                                        @endif
                                        @if(request('hospital_name'))
                                            Name: {{ request('hospital_name') }}, 
                                        @endif
                                        @if(request('service_type'))
                                            Service: {{ ucfirst(request('service_type')) }}, 
                                        @endif
                                        @if(request('state'))
                                            State: {{ request('state') }}
                                        @endif
                                        )
                                    </small>
                                @endif
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($hospitals->count() > 0)
                                <div class="row">
                                    @foreach($hospitals as $hospital)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">{{ $hospital->hospital_name }}</h5>
                                                <span class="badge badge-success">Approved</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <p class="mb-1">
                                                        <i class="fas fa-map-marker-alt text-danger"></i> 
                                                        <strong>Address:</strong> {{ $hospital->address }}
                                                    </p>
                                                    <p class="mb-1">
                                                        <i class="fas fa-city text-primary"></i> 
                                                        <strong>City:</strong> {{ $hospital->city }}, {{ $hospital->state }}
                                                    </p>
                                                    <p class="mb-1">
                                                        <i class="fas fa-phone text-success"></i> 
                                                        <strong>Contact:</strong> {{ $hospital->contact_phone }}
                                                    </p>
                                                    <p class="mb-1">
                                                        <i class="fas fa-user-md text-warning"></i> 
                                                        <strong>Contact Person:</strong> {{ $hospital->contact_person }}
                                                    </p>
                                                </div>
                                                
                                                <!-- Available Services -->
                                                <div class="mb-3">
                                                    <h6>Available Services:</h6>
                                                    <div>
                                                        <span class="badge badge-primary mr-1 mb-1">
                                                            <i class="fas fa-virus"></i> COVID-19 Test
                                                        </span>
                                                        @if($hospital->availableVaccines()->count() > 0)
                                                            <span class="badge badge-success mr-1 mb-1">
                                                                <i class="fas fa-syringe"></i> Vaccination
                                                            </span>
                                                        @else
                                                            <span class="badge badge-secondary mr-1 mb-1">
                                                                <i class="fas fa-syringe"></i> Vaccination (Not Available)
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <!-- Available Vaccines -->
                                                @if($hospital->vaccines->count() > 0)
                                                <div class="mb-3">
                                                    <h6>Available Vaccines:</h6>
                                                    <div class="d-flex flex-wrap">
                                                        @foreach($hospital->availableVaccines()->take(3)->get() as $vaccine)
                                                            <span class="badge badge-info mr-1 mb-1">
                                                                {{ $vaccine->name }}
                                                                @if($vaccine->pivot->available_quantity > 0)
                                                                    <span class="badge badge-light">{{ $vaccine->pivot->available_quantity }} left</span>
                                                                @endif
                                                            </span>
                                                        @endforeach
                                                        @if($hospital->availableVaccines()->count() > 3)
                                                            <span class="badge badge-light">
                                                                +{{ $hospital->availableVaccines()->count() - 3 }} more
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                                
                                                <!-- Appointment Stats -->
                                                <div class="small text-muted">
                                                    <i class="fas fa-calendar-check"></i> 
                                                    Today's Appointments: 
                                                    {{ $hospital->appointments()
                                                        ->whereDate('appointment_date', today())
                                                        ->whereIn('status', ['pending', 'approved'])
                                                        ->count() }}
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <a href="{{ route('patient.hospitals.show', $hospital->id) }}" 
                                                           class="btn btn-info btn-sm btn-block">
                                                            <i class="fas fa-info-circle"></i> Details
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a href="{{ route('patient.appointments.create', $hospital->id) }}" 
                                                           class="btn btn-success btn-sm btn-block">
                                                            <i class="fas fa-calendar-plus"></i> Book Now
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- Pagination -->
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $hospitals->withQueryString()->links() }}
                                </div>
                                
                            @else
                                <div class="text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-hospital fa-4x text-muted"></i>
                                    </div>
                                    <h4>No Hospitals Found</h4>
                                    <p class="text-muted mb-4">Try adjusting your search criteria</p>
                                    
                                    @if(app()->environment('local'))
                                        <div class="alert alert-info text-left mt-4">
                                            <h6>Debug Information:</h6>
                                            <ul class="mb-0">
                                                <li><strong>Total Approved Hospitals:</strong> {{ \App\Models\Hospital::where('status', 'approved')->count() }}</li>
                                                <li><strong>City Filter:</strong> {{ request('city') ?: 'Not applied' }}</li>
                                                <li><strong>Hospital Name Filter:</strong> {{ request('hospital_name') ?: 'Not applied' }}</li>
                                                <li><strong>Service Type Filter:</strong> {{ request('service_type') ?: 'Not applied' }}</li>
                                                <li><strong>State Filter:</strong> {{ request('state') ?: 'Not applied' }}</li>
                                            </ul>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-4">
                                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                                            <i class="fas fa-redo"></i> Reset Search
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-suggest for cities
    $('#city').on('input', function() {
        var city = $(this).val();
        if (city.length > 2) {
            // You can implement AJAX for city suggestions here
        }
    });
    
    // Form validation
    $('#searchForm').submit(function(e) {
        var city = $('#city').val();
        var hospitalName = $('#hospital_name').val();
        var state = $('#state').val();
        
        // Check if at least one search criteria is provided
        if (!city && !hospitalName && !state) {
            e.preventDefault();
            alert('Please enter at least one search criteria (City, Hospital Name, or State)');
            return false;
        }
        
        // Validate city format (optional)
        if (city && city.length < 2) {
            e.preventDefault();
            alert('Please enter a valid city name (minimum 2 characters)');
            return false;
        }
    });
});
</script>
@endpush
@endsection