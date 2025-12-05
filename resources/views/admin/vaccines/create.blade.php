@extends('layouts.app')

@section('title', 'Add Vaccine - Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Add New Vaccine</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.vaccines.store') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Vaccine Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required
                                   placeholder="Enter vaccine name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="manufacturer" class="form-label">Manufacturer *</label>
                            <input type="text" class="form-control @error('manufacturer') is-invalid @enderror" 
                                   id="manufacturer" name="manufacturer" value="{{ old('manufacturer') }}" required
                                   placeholder="Enter manufacturer">
                            @error('manufacturer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_doses" class="form-label">Total Doses *</label>
                            <input type="number" class="form-control @error('total_doses') is-invalid @enderror" 
                                   id="total_doses" name="total_doses" value="{{ old('total_doses') }}" required min="1"
                                   placeholder="Enter total doses">
                            @error('total_doses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="available_doses" class="form-label">Available Doses *</label>
                            <input type="number" class="form-control @error('available_doses') is-invalid @enderror" 
                                   id="available_doses" name="available_doses" value="{{ old('available_doses') }}" required min="0"
                                   placeholder="Enter available doses">
                            @error('available_doses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Save Vaccine
                        </button>
                        <a href="{{ route('admin.vaccines') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection