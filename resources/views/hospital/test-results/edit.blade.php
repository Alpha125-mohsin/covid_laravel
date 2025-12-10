@extends('layouts.hospital')

@section('title', 'Edit Test Result')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hospital.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('hospital.test-results') }}">Test Results</a></li>
                        <li class="breadcrumb-item active">Edit Result</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Test Result</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="mb-4">
                        <h4 class="header-title">Patient Details</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Patient:</strong> {{ $testResult->patient->name }}</p>
                                <p><strong>Email:</strong> {{ $testResult->patient->email }}</p>
                                <p><strong>Phone:</strong> {{ $testResult->patient->phone }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Appointment Date:</strong> 
                                    @if($testResult->appointment)
                                        {{ \Carbon\Carbon::parse($testResult->appointment->appointment_date)->format('d M, Y') }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                                <p><strong>Original Test Date:</strong> {{ \Carbon\Carbon::parse($testResult->test_date)->format('d M, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('hospital.test-results.update', $testResult) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <h4 class="header-title mb-3">Update Test Result</h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="result" class="form-label">Test Result <span class="text-danger">*</span></label>
                                    <select class="form-control @error('result') is-invalid @enderror" id="result" name="result" required>
                                        <option value="positive" {{ old('result', $testResult->result) == 'positive' ? 'selected' : '' }}>Positive</option>
                                        <option value="negative" {{ old('result', $testResult->result) == 'negative' ? 'selected' : '' }}>Negative</option>
                                        <option value="inconclusive" {{ old('result', $testResult->result) == 'inconclusive' ? 'selected' : '' }}>Inconclusive</option>
                                    </select>
                                    @error('result')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="test_date" class="form-label">Test Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('test_date') is-invalid @enderror" 
                                           id="test_date" name="test_date" value="{{ old('test_date', $testResult->test_date->format('Y-m-d')) }}" required>
                                    @error('test_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tested_by" class="form-label">Tested By <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tested_by') is-invalid @enderror" 
                                           id="tested_by" name="tested_by" value="{{ old('tested_by', $testResult->tested_by) }}" required>
                                    @error('tested_by')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="certificate" class="form-label">Update Certificate (Optional)</label>
                                    <input type="file" class="form-control @error('certificate') is-invalid @enderror" 
                                           id="certificate" name="certificate" accept=".pdf,.jpg,.png">
                                    <small class="text-muted">
                                        @if($testResult->certificate_path)
                                            Current: <a href="{{ route('hospital.test-results.download-certificate', $testResult) }}" target="_blank">Download</a>
                                        @else
                                            No certificate uploaded
                                        @endif
                                    </small>
                                    @error('certificate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" 
                                      name="notes" rows="3">{{ old('notes', $testResult->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="text-end">
                            <a href="{{ route('hospital.test-results') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Test Result</button>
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
        // Initialize date picker
        flatpickr("#test_date", {
            dateFormat: "Y-m-d",
            maxDate: "today"
        });
    });
</script>
@endsection