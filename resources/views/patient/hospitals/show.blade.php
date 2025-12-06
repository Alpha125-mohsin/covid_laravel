@extends('layouts.app')

@section('title', 'Hospital Details - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-hospital me-2"></i> Hospital Details</h2>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Search
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <!-- Hospital Information Card -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ $hospital->hospital_name }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-map-marker-alt text-danger me-2"></i> Address</h6>
                        <p class="mb-1">{{ $hospital->address }}</p>
                        <p class="mb-1">{{ $hospital->city }}, {{ $hospital->state }} - {{ $hospital->pincode }}</p>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-phone text-success me-2"></i> Contact Information</h6>
                        <p class="mb-1"><strong>Contact Person:</strong> {{ $hospital->contact_person }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $hospital->contact_phone }}</p>
                        <p class="mb-0"><strong>License:</strong> {{ $hospital->license_number }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-info-circle text-info me-2"></i> Hospital Status</h6>
                        <p class="mb-0">
                            <span class="badge bg-success">Approved</span>
                            <span class="ms-2">This hospital is approved and accepting appointments</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Vaccines -->
        @if($availableVaccines && $availableVaccines->count() > 0)
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-syringe me-2"></i> Available Vaccines</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($availableVaccines as $vaccine)
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-2">{{ $vaccine->name }}</h6>
                            <p class="mb-1 small text-muted">
                                <i class="fas fa-industry me-1"></i> {{ $vaccine->manufacturer }}
                            </p>
                            <p class="mb-1 small text-muted">
                                <i class="fas fa-vial me-1"></i> Available Doses: {{ $vaccine->available_doses }}
                            </p>
                            <p class="mb-0">
                                <span class="badge bg-success">Available</span>
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Vaccine Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center py-3">
                    <i class="fas fa-syringe fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No vaccines currently available at this hospital</p>
                    <p class="small text-muted">COVID testing appointments are still available</p>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4 mb-4">
        <!-- Appointment Booking Form -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-plus me-2"></i> Book Appointment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('patient.hospitals.book', $hospital->id) }}" id="appointmentForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Appointment Type *</label>
                        <select class="form-control @error('type') is-invalid @enderror" 
                                id="type" name="type" required onchange="toggleVaccineField()">
                            <option value="">Select Type</option>
                            <option value="test" {{ old('type') == 'test' ? 'selected' : '' }}>COVID Test</option>
                            @if($availableVaccines && $availableVaccines->count() > 0)
                            <option value="vaccination" {{ old('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                            @endif
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(!$availableVaccines || $availableVaccines->count() == 0)
                        <div class="form-text text-warning">
                            <i class="fas fa-info-circle me-1"></i> Vaccination appointments currently unavailable
                        </div>
                        @endif
                    </div>
                    
                    <!-- Vaccine Selection (only for vaccination and if vaccines are available) -->
                    @if($availableVaccines && $availableVaccines->count() > 0)
                    <div class="mb-3" id="vaccineField" style="display: none;">
                        <label for="vaccine_id" class="form-label">Select Vaccine *</label>
                        <select class="form-control @error('vaccine_id') is-invalid @enderror" 
                                id="vaccine_id" name="vaccine_id">
                            <option value="">Select Vaccine</option>
                            @foreach($availableVaccines as $vaccine)
                            <option value="{{ $vaccine->id }}" {{ old('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                {{ $vaccine->name }} ({{ $vaccine->manufacturer }}) - {{ $vaccine->available_doses }} doses
                            </option>
                            @endforeach
                        </select>
                        @error('vaccine_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @else
                    <!-- Hidden field for vaccination type if no vaccines available -->
                    <input type="hidden" id="vaccine_id" name="vaccine_id" value="">
                    <div id="vaccineField" style="display: none;">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No vaccines available for vaccination appointments at this hospital.
                        </div>
                    </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label">Date *</label>
                            <input type="date" class="form-control @error('appointment_date') is-invalid @enderror" 
                                   id="appointment_date" name="appointment_date" 
                                   value="{{ old('appointment_date') }}" required
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label">Time *</label>
                            <select class="form-control @error('appointment_time') is-invalid @enderror" 
                                    id="appointment_time" name="appointment_time" required>
                                <option value="">Select Time</option>
                                <option value="09:00" {{ old('appointment_time') == '09:00' ? 'selected' : '' }}>09:00 AM</option>
                                <option value="10:00" {{ old('appointment_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                                <option value="11:00" {{ old('appointment_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                                <option value="12:00" {{ old('appointment_time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="14:00" {{ old('appointment_time') == '14:00' ? 'selected' : '' }}>02:00 PM</option>
                                <option value="15:00" {{ old('appointment_time') == '15:00' ? 'selected' : '' }}>03:00 PM</option>
                                <option value="16:00" {{ old('appointment_time') == '16:00' ? 'selected' : '' }}>04:00 PM</option>
                                <option value="17:00" {{ old('appointment_time') == '17:00' ? 'selected' : '' }}>05:00 PM</option>
                            </select>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason (Optional)</label>
                        <textarea class="form-control @error('reason') is-invalid @enderror" 
                                  id="reason" name="reason" rows="2" 
                                  placeholder="Briefly describe the reason for appointment">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                               id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the terms and conditions. I understand that this appointment requires hospital approval.
                        </label>
                        @error('terms')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check me-2"></i> Book Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Important Information -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i> Important Information</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Bring your ID proof</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Arrive 15 minutes early</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Wear a mask</li>
                    <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i> Follow hospital guidelines</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Hospital Services -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-stethoscope me-2"></i> Services Offered</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-6 mb-3 text-center">
                <div class="border rounded p-3">
                    <i class="fas fa-vial fa-2x text-primary mb-2"></i>
                    <h6>COVID Testing</h6>
                    <p class="small text-muted mb-0">RT-PCR & Rapid Antigen Tests</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 text-center">
                <div class="border rounded p-3">
                    <i class="fas fa-syringe fa-2x text-success mb-2"></i>
                    <h6>Vaccination</h6>
                    <p class="small text-muted mb-0">
                        @if($availableVaccines && $availableVaccines->count() > 0)
                        {{ $availableVaccines->count() }} vaccines available
                        @else
                        Currently unavailable
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 text-center">
                <div class="border rounded p-3">
                    <i class="fas fa-file-medical fa-2x text-info mb-2"></i>
                    <h6>Certificates</h6>
                    <p class="small text-muted mb-0">Digital Test & Vaccination Certificates</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 text-center">
                <div class="border rounded p-3">
                    <i class="fas fa-ambulance fa-2x text-danger mb-2"></i>
                    <h6>Emergency</h6>
                    <p class="small text-muted mb-0">24/7 Emergency Services</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date to tomorrow
    const dateInput = document.getElementById('appointment_date');
    if (dateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        dateInput.min = tomorrow.toISOString().split('T')[0];
        
        // Set default to tomorrow if empty
        if (!dateInput.value) {
            dateInput.value = tomorrow.toISOString().split('T')[0];
        }
    }
    
    // Initialize vaccine field based on current selection
    toggleVaccineField();
});

function toggleVaccineField() {
    const typeSelect = document.getElementById('type');
    const vaccineField = document.getElementById('vaccineField');
    const vaccineSelect = document.getElementById('vaccine_id');
    
    if (!vaccineField) return;
    
    if (typeSelect.value === 'vaccination') {
        vaccineField.style.display = 'block';
        if (vaccineSelect) {
            vaccineSelect.required = true;
        }
    } else {
        vaccineField.style.display = 'none';
        if (vaccineSelect) {
            vaccineSelect.required = false;
            vaccineSelect.value = '';
        }
    }
}

// Form validation
document.getElementById('appointmentForm').addEventListener('submit', function(e) {
    const typeSelect = document.getElementById('type');
    const vaccineSelect = document.getElementById('vaccine_id');
    const termsCheckbox = document.getElementById('terms');
    const vaccineField = document.getElementById('vaccineField');
    
    if (!termsCheckbox.checked) {
        e.preventDefault();
        alert('Please agree to the terms and conditions.');
        return;
    }
    
    if (typeSelect.value === 'vaccination') {
        // Check if vaccines are available
        if (vaccineField && vaccineField.querySelector('.alert-warning')) {
            e.preventDefault();
            alert('Vaccination appointments are not available at this hospital.');
            return;
        }
        
        if (vaccineSelect && !vaccineSelect.value) {
            e.preventDefault();
            alert('Please select a vaccine for vaccination appointment.');
            return;
        }
    }
    
    // Additional validation for date
    const dateInput = document.getElementById('appointment_date');
    if (dateInput.value) {
        const selectedDate = new Date(dateInput.value);
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        tomorrow.setHours(0, 0, 0, 0);
        
        if (selectedDate < tomorrow) {
            e.preventDefault();
            alert('Appointment date must be at least tomorrow.');
            return;
        }
    }
});
</script>
@endsection