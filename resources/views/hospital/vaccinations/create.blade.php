@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Record Vaccination</h4>
                    <a href="{{ route('hospital.vaccinations') }}" class="btn btn-secondary btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Vaccinations
                    </a>
                </div>
                <div class="card-body">
                    <!-- Appointment Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Appointment Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Patient:</strong>
                                    <p>{{ $appointment->patient->name }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Appointment Date:</strong>
                                    <p>{{ $appointment->appointment_date->format('d M, Y') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Vaccine:</strong>
                                    <p>{{ $appointment->vaccine->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Patient Email:</strong>
                                    <p>{{ $appointment->patient->email }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Patient Phone:</strong>
                                    <p>{{ $appointment->patient->phone ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Date of Birth:</strong>
                                    <p>{{ $appointment->patient->dob ? \Carbon\Carbon::parse($appointment->patient->dob)->format('d M, Y') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Check if patient has previous vaccinations -->
                    @php
                        $previousVaccinations = $appointment->patient->vaccinationRecords()
                            ->whereHas('appointment', function($q) use ($appointment) {
                                $q->where('hospital_id', $appointment->hospital_id);
                            })
                            ->with(['appointment.vaccine'])
                            ->get();
                    @endphp
                    
                    @if($previousVaccinations->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Previous Vaccinations</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Vaccine</th>
                                            <th>Dose</th>
                                            <th>Batch No.</th>
                                            <th>Administered By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($previousVaccinations as $record)
                                            <tr>
                                                <td>{{ $record->vaccination_date->format('d M, Y') }}</td>
                                                <td>{{ $record->appointment->vaccine->name ?? 'N/A' }}</td>
                                                <td><span class="badge badge-primary">Dose {{ $record->dose_number }}</span></td>
                                                <td><code>{{ $record->batch_number }}</code></td>
                                                <td>{{ $record->administered_by }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Vaccination Form -->
                    <form method="POST" action="{{ route('hospital.vaccinations.store', $appointment->id) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dose_number">Dose Number *</label>
                                    <select name="dose_number" id="dose_number" 
                                            class="form-control @error('dose_number') is-invalid @enderror" required>
                                        <option value="">Select Dose Number</option>
                                        <option value="1" {{ old('dose_number') == '1' ? 'selected' : '' }}>Dose 1</option>
                                        <option value="2" {{ old('dose_number') == '2' ? 'selected' : '' }}>Dose 2</option>
                                        <option value="3" {{ old('dose_number') == '3' ? 'selected' : '' }}>Dose 3 (Booster)</option>
                                    </select>
                                    @error('dose_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Select the dose number being administered</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vaccination_date">Vaccination Date *</label>
                                    <input type="date" name="vaccination_date" id="vaccination_date" 
                                           class="form-control @error('vaccination_date') is-invalid @enderror" 
                                           value="{{ old('vaccination_date', date('Y-m-d')) }}" required>
                                    @error('vaccination_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_number">Batch Number *</label>
                                    <input type="text" name="batch_number" id="batch_number" 
                                           class="form-control @error('batch_number') is-invalid @enderror" 
                                           value="{{ old('batch_number') }}" required>
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror>
                                    <small class="text-muted">Enter the vaccine batch/lot number</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="administered_by">Administered By *</label>
                                    <input type="text" name="administered_by" id="administered_by" 
                                           class="form-control @error('administered_by') is-invalid @enderror" 
                                           value="{{ old('administered_by', auth()->user()->name) }}" required>
                                    @error('administered_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Name of the doctor/nurse who administered the vaccine</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="certificate_path">Certificate Number</label>
                                    <input type="text" name="certificate_path" id="certificate_path" 
                                           class="form-control @error('certificate_path') is-invalid @enderror" 
                                           value="{{ old('certificate_path') }}">
                                    @error('certificate_path')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Vaccination certificate or reference number</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="side_effects">Side Effects / Observations</label>
                            <textarea name="side_effects" id="side_effects" rows="4" 
                                      class="form-control @error('side_effects') is-invalid @enderror">{{ old('side_effects') }}</textarea>
                            @error('side_effects')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="text-muted">Note any side effects observed after vaccination</small>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" name="confirm_dose" id="confirm_dose" 
                                   class="form-check-input @error('confirm_dose') is-invalid @enderror" required>
                            <label class="form-check-label" for="confirm_dose">
                                I confirm that the vaccine has been administered as per the details above.
                            </label>
                            @error('confirm_dose')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-syringe"></i> Record Vaccination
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
        // Set max date to today for vaccination date
        var today = new Date().toISOString().split('T')[0];
        $('#vaccination_date').attr('max', today);
        
        // Form validation
        $('#vaccination_date').on('change', function() {
            var selectedDate = new Date(this.value);
            var today = new Date();
            
            if (selectedDate > today) {
                alert('Vaccination date cannot be in the future.');
                this.value = today.toISOString().split('T')[0];
            }
        });
        
        // Auto-calculate dose number based on previous vaccinations
        $('#dose_number').on('focus', function() {
            if ($(this).val() === '') {
                // You could auto-set to next dose based on previous vaccinations
                // For now, just leave it blank
            }
        });
    });
</script>
@endsection