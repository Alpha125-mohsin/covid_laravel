@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-search"></i> Search Hospitals
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('patient.hospitals.search') }}">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" name="city" id="city" class="form-control" 
                                                   value="{{ request('city') }}" placeholder="Enter city name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="search">Hospital Name</label>
                                            <input type="text" name="search" id="search" class="form-control" 
                                                   value="{{ request('search') }}" placeholder="Search hospital name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="service_type">Service Type</label>
                                            <select name="service_type" id="service_type" class="form-control">
                                                <option value="">All Services</option>
                                                <option value="test" {{ request('service_type') == 'test' ? 'selected' : '' }}>COVID-19 Test</option>
                                                <option value="vaccination" {{ request('service_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <label for="state">State (Optional)</label>
                                            <input type="text" name="state" id="state" class="form-control" 
                                                   value="{{ request('state') }}" placeholder="Enter state">
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button type="submit" class="btn btn-primary mt-4">
                                            <i class="fas fa-search"></i> Search Hospitals
                                        </button>
                                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-secondary mt-4">
                                            <i class="fas fa-redo"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search Results -->
                    <div class="row">
                        @forelse($hospitals as $hospital)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">{{ $hospital->hospital_name }}</h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        {{ $hospital->address }}, {{ $hospital->city }}, {{ $hospital->state }}
                                    </p>
                                    <p class="card-text">
                                        <i class="fas fa-phone"></i> {{ $hospital->contact_phone }}
                                    </p>
                                    <p class="card-text">
                                        <i class="fas fa-user-md"></i> {{ $hospital->contact_person }}
                                    </p>
                                    
                                    @if($hospital->vaccines->count() > 0)
                                    <div class="mt-3">
                                        <small class="text-muted">Available Vaccines:</small>
                                        <div>
                                            @foreach($hospital->vaccines->take(3) as $vaccine)
                                                <span class="badge badge-primary mr-1">{{ $vaccine->name }}</span>
                                            @endforeach
                                            @if($hospital->vaccines->count() > 3)
                                                <span class="badge badge-light">+{{ $hospital->vaccines->count() - 3 }} more</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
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
                                                <i class="fas fa-calendar-plus"></i> Book
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-md-12">
                            <div class="alert alert-warning text-center py-5">
                                <i class="fas fa-hospital fa-3x mb-3"></i>
                                <h4>No Hospitals Found</h4>
                                <p class="mb-0">Try adjusting your search criteria</p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($hospitals->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $hospitals->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection