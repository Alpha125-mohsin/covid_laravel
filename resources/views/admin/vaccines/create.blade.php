@extends('layouts.admin')

@section('title', 'Add New Vaccine')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Add New Vaccine</h5>
                    <a href="{{ route('admin.vaccines') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Vaccines
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.vaccines.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vaccine Name *</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="e.g., Covishield, Covaxin"
                                    required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Manufacturer *</label>
                                <input type="text" name="manufacturer"
                                    class="form-control @error('manufacturer') is-invalid @enderror"
                                    value="{{ old('manufacturer') }}"
                                    placeholder="e.g., Serum Institute, Bharat Biotech"
                                    required>
                                @error('manufacturer')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type</label>
                                <input type="text" name="type"
                                    class="form-control @error('type') is-invalid @enderror"
                                    value="{{ old('type') }}"
                                    placeholder="e.g., mRNA, Viral Vector">
                                @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Doses Required *</label>
                                <select name="doses_required"
                                    class="form-control @error('doses_required') is-invalid @enderror"
                                    required>
                                    <option value="">Select Doses</option>
                                    <option value="1" {{ old('doses_required', $vaccine->doses_required ?? 2) == 1 ? 'selected' : '' }}>1 Dose</option>
                                    <option value="2" {{ old('doses_required', $vaccine->doses_required ?? 2) == 2 ? 'selected' : '' }}>2 Doses</option>
                                    <option value="3" {{ old('doses_required', $vaccine->doses_required ?? 2) == 3 ? 'selected' : '' }}>3 Doses</option>
                                </select>
                                @error('doses_required')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Doses *</label>
                                <input type="number" name="total_doses"
                                    class="form-control @error('total_doses') is-invalid @enderror"
                                    value="{{ old('total_doses') }}"
                                    min="0"
                                    placeholder="0"
                                    required>
                                @error('total_doses')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Available Doses *</label>
                                <input type="number" name="available_doses"
                                    class="form-control @error('available_doses') is-invalid @enderror"
                                    value="{{ old('available_doses', 0) }}"
                                    min="0"
                                    placeholder="0"
                                    required>
                                @error('available_doses')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    required>
                                    <option value="">Select Status</option>
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Optional description about the vaccine...">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Vaccine
                            </button>
                            <a href="{{ route('admin.vaccines') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection