@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Test Result</h4>
                    <a href="{{ route('hospital.test-results') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Test Results
                    </a>
                </div>
                <div class="card-body">
                    <!-- Appointment Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Appointment Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Patient:</strong>
                                    <p>{{ $appointment->patient->name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Appointment Date:</strong>
                                    <p>{{ $appointment->appointment_date->format('d M, Y') }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Patient Email:</strong>
                                    <p>{{ $appointment->patient->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Patient Phone:</strong>
                                    <p>{{ $appointment->patient->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Test Result Form -->
                    <form method="POST" action="{{ route('hospital.test-results.store', $appointment->id) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="test_date">Test Date *</label>
                                    <input type="date" name="test_date" id="test_date" 
                                           class="form-control @error('test_date') is-invalid @enderror" 
                                           value="{{ old('test_date', date('Y-m-d')) }}" required>
                                    @error('test_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="result">Test Result *</label>
                                    <select name="result" id="result" 
                                            class="form-control @error('result') is-invalid @enderror" required>
                                        <option value="">Select Result</option>
                                        <option value="positive" {{ old('result') == 'positive' ? 'selected' : '' }}>Positive</option>
                                        <option value="negative" {{ old('result') == 'negative' ? 'selected' : '' }}>Negative</option>
                                        <option value="inconclusive" {{ old('result') == 'inconclusive' ? 'selected' : '' }}>Inconclusive</option>
                                    </select>
                                    @error('result')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tested_by">Tested By *</label>
                                    <input type="text" name="tested_by" id="tested_by" 
                                           class="form-control @error('tested_by') is-invalid @enderror" 
                                           value="{{ old('tested_by', auth()->user()->name) }}" required>
                                    @error('tested_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Name of the doctor or technician who performed the test</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="certificate_path">Certificate Number</label>
                                    <input type="text" name="certificate_path" id="certificate_path" 
                                           class="form-control @error('certificate_path') is-invalid @enderror" 
                                           value="{{ old('certificate_path') }}">
                                    @error('certificate_path')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Enter certificate or report number</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes / Observations</label>
                            <textarea name="notes" id="notes" rows="4" 
                                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="text-muted">Additional notes, symptoms observed, or recommendations</small>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Test Result
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Set max date to today for test date
        var today = new Date().toISOString().split('T')[0];
        $('#test_date').attr('max', today);
        
        // Form validation
        $('#test_date').on('change', function() {
            var selectedDate = new Date(this.value);
            var today = new Date();
            
            if (selectedDate > today) {
                alert('Test date cannot be in the future.');
                this.value = today.toISOString().split('T')[0];
            }
        });
    });
</script>
@endsection