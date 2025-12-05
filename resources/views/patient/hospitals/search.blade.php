@extends('layouts.app')

@section('title', 'Search Hospitals - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-search me-2"></i> Search Hospitals</h2>
        <p class="text-muted">Find hospitals for COVID testing or vaccination</p>
    </div>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('patient.hospitals.search') }}" method="GET">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by hospital name, city, or state..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2 mb-3">
                    <select name="type" class="form-select">
                        <option value="">All Services</option>
                        <option value="test" {{ request('type') == 'test' ? 'selected' : '' }}>Testing</option>
                        <option value="vaccination" {{ request('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Search Results -->
@if($hospitals->count() > 0)
    <div class="row">
        @foreach($hospitals as $hospital)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">{{ $hospital->hospital_name }}</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                {{ $hospital->city }}, {{ $hospital->state }}
                            </p>
                        </div>
                        <span class="badge bg-success">Approved</span>
                    </div>
                    
                    <p class="card-text mb-3">
                        <i class="fas fa-phone text-primary me-2"></i>
                        {{ $hospital->contact_phone }}
                    </p>
                    
                    @if($hospital->vaccines->count() > 0)
                    <div class="mb-3">
                        <p class="mb-1 small"><strong>Available Vaccines:</strong></p>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($hospital->vaccines->take(3) as $vaccine)
                                <span class="badge bg-info">{{ $vaccine->name }}</span>
                            @endforeach
                            @if($hospital->vaccines->count() > 3)
                                <span class="badge bg-secondary">+{{ $hospital->vaccines->count() - 3 }} more</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <div class="mt-3">
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="{{ route('patient.hospitals.show', $hospital->id) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-info-circle me-1"></i> Details
                            </a>
                            <a href="{{ route('patient.hospitals.show', $hospital->id) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-calendar-plus me-1"></i> Book Appointment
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
        {{ $hospitals->links() }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-hospital-symbol fa-4x text-muted mb-4"></i>
            <h4>No Hospitals Found</h4>
            <p class="text-muted mb-4">
                @if(request()->has('search'))
                    No hospitals match your search criteria "{{ request('search') }}"
                @else
                    No hospitals available at the moment
                @endif
            </p>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-outline-primary">
                <i class="fas fa-redo me-2"></i> Clear Search
            </a>
        </div>
    </div>
@endif

<!-- Information Section -->
<div class="card mt-5">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> How to Book an Appointment</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3">
                <div class="border rounded p-3">
                    <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <span class="text-white fw-bold">1</span>
                    </div>
                    <h6>Search Hospital</h6>
                    <p class="small text-muted">Find hospitals near you</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="border rounded p-3">
                    <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <span class="text-white fw-bold">2</span>
                    </div>
                    <h6>View Details</h6>
                    <p class="small text-muted">Check services and availability</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="border rounded p-3">
                    <div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <span class="text-white fw-bold">3</span>
                    </div>
                    <h6>Book Appointment</h6>
                    <p class="small text-muted">Select date and time</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="border rounded p-3">
                    <div class="rounded-circle bg-info d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <span class="text-white fw-bold">4</span>
                    </div>
                    <h6>Get Confirmation</h6>
                    <p class="small text-muted">Wait for hospital approval</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection