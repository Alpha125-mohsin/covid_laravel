@extends('layouts.app')

@section('title', 'Book Appointment')
@section('page-title', 'Book Appointment')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patient.hospitals.search') }}">Find Hospitals</a></li>
    <li class="breadcrumb-item active">Book Appointment</li>
@endsection

@section('page-actions')
    <a href="{{ route('patient.hospitals.search') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left"></i> Back to Hospitals
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <!-- Hospital Information Card -->
        <div class="card mb-4">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-hospital me-2"></i> Hospital Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="mb-3">{{ $hospital->hospital_name }}</h4>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <strong>Address:</strong>
                                </p>
                                <p class="ms-4">{{ $hospital->address }}, {{ $hospital->city }}, {{ $hospital->state }} - {{ $hospital->pincode }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <strong>Contact:</strong>
                                </p>
                                <p class="ms-4">{{ $hospital->contact_phone }}</p>
                                <p class="mb-2">
                                    <i class="fas fa-user-md text-primary me-2"></i>
                                    <strong>Contact Person:</strong>
                                </p>
                                <p class="ms-4">{{ $hospital->contact_person }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="fas fa-info-circle text-info me-2"></i>Hospital Status</h6>
                                @if($hospital->status === 'approved')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Approved
                                    </span>
                                @elseif($hospital->status === 'pending')
                                    <span class="badge bg-warning px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending Approval
                                    </span>
                                @else
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-times-circle me-1"></i> Rejected
                                    </span>
                                @endif
                                
                                @if($hospital->status !== 'approved')
                                    <div class="alert alert-warning mt-3">
                                        <small>
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            This hospital is not yet approved. Appointments may not be processed.
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointment Booking Form -->
        <div class="card">
            <div class="card-header bg-gradient-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-plus me-2"></i> Appointment Details
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('patient.appointments.store') }}" id="bookingForm">
                    @csrf
                    <input type="hidden" name="hospital_id" value="{{ $hospital->id }}">

                    <div class="row">
                        <!-- Appointment Type -->
                        <div class="col-md-6 mb-3">
                            <label for="appointment_type" class="form-label">
                                <i class="fas fa-stethoscope me-1"></i> Appointment Type *
                            </label>
                            <select name="appointment_type" id="appointment_type" 
                                    class="form-control @error('appointment_type') is-invalid @enderror" required 
                                    onchange="toggleVaccineField()">
                                <option value="">-- Select Appointment Type --</option>
                                <option value="test" {{ old('appointment_type') == 'test' ? 'selected' : '' }}>
                                    <i class="fas fa-virus me-1"></i> COVID-19 Test
                                </option>
                                <option value="vaccination" {{ old('appointment_type') == 'vaccination' ? 'selected' : '' }}>
                                    <i class="fas fa-syringe me-1"></i> Vaccination
                                </option>
                            </select>
                            @error('appointment_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Choose between COVID-19 test or vaccination
                            </div>
                        </div>

                        <!-- Vaccine Selection (shown only for vaccination) -->
                        <div class="col-md-6 mb-3" id="vaccineField" style="display: none;">
                            <label for="vaccine_id" class="form-label">
                                <i class="fas fa-syringe me-1"></i> Select Vaccine *
                            </label>
                            <select name="vaccine_id" id="vaccine_id" 
                                    class="form-control select2 @error('vaccine_id') is-invalid @enderror">
                                <option value="">-- Select Vaccine --</option>
                                @foreach($availableVaccines as $vaccine)
                                    <option value="{{ $vaccine->id }}" 
                                            data-available="{{ $vaccine->pivot->available_quantity }}"
                                            {{ old('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                        {{ $vaccine->name }} - {{ $vaccine->manufacturer }}
                                        <small class="text-muted">
                                            (Available: {{ $vaccine->pivot->available_quantity }} doses)
                                        </small>
                                    </option>
                                @endforeach
                            </select>
                            @error('vaccine_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="vaccineInfo">
                                Select the vaccine you want to receive
                            </div>
                        </div>

                        <!-- Appointment Date -->
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label">
                                <i class="fas fa-calendar-day me-1"></i> Appointment Date *
                            </label>
                            <input type="date" name="appointment_date" id="appointment_date" 
                                   class="form-control @error('appointment_date') is-invalid @enderror" 
                                   value="{{ old('appointment_date', date('Y-m-d', strtotime('+1 day'))) }}" 
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                   max="{{ date('Y-m-d', strtotime('+60 days')) }}" 
                                   required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Select a date between tomorrow and 60 days from now
                            </div>
                        </div>

                        <!-- Appointment Time -->
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label">
                                <i class="fas fa-clock me-1"></i> Preferred Time *
                            </label>
                            <select name="appointment_time" id="appointment_time" 
                                    class="form-control @error('appointment_time') is-invalid @enderror" required>
                                <option value="">-- Select Time Slot --</option>
                                @php
                                    $timeSlots = [
                                        '09:00' => '9:00 AM',
                                        '10:00' => '10:00 AM',
                                        '11:00' => '11:00 AM',
                                        '12:00' => '12:00 PM',
                                        '14:00' => '2:00 PM',
                                        '15:00' => '3:00 PM',
                                        '16:00' => '4:00 PM',
                                        '17:00' => '5:00 PM'
                                    ];
                                @endphp
                                @foreach($timeSlots as $value => $label)
                                    <option value="{{ $value }}" {{ old('appointment_time') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Hospital hours: 9:00 AM - 5:00 PM (1-hour lunch break from 1:00-2:00 PM)
                            </div>
                        </div>

                        <!-- Reason for Appointment -->
                        <div class="col-12 mb-3">
                            <label for="reason" class="form-label">
                                <i class="fas fa-comment-medical me-1"></i> Reason for Appointment (Optional)
                            </label>
                            <textarea name="reason" id="reason" 
                                      class="form-control @error('reason') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Please provide any relevant medical information, symptoms, or specific requirements...">{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Help the hospital prepare better for your visit
                            </div>
                        </div>

                        <!-- Patient Information Summary -->
                        <div class="col-12">
                            <div class="card bg-light mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-user-circle me-1"></i> Your Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <p class="mb-1"><strong>Name:</strong></p>
                                            <p class="text-primary">{{ auth()->user()->name }}</p>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <p class="mb-1"><strong>Email:</strong></p>
                                            <p>{{ auth()->user()->email }}</p>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <p class="mb-1"><strong>Phone:</strong></p>
                                            <p>{{ auth()->user()->phone ?? 'Not provided' }}</p>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <p class="mb-1"><strong>Age:</strong></p>
                                            <p>
                                                @if(auth()->user()->dob)
                                                    {{ \Carbon\Carbon::parse(auth()->user()->dob)->age }} years
                                                @else
                                                    Not provided
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mt-2 mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        To update your information, please visit 
                                        <a href="{{ route('patient.profile') }}" class="alert-link fw-bold">your profile</a>.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="col-12 mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                                       id="terms" name="terms" {{ old('terms') ? 'checked' : '' }} required>
                                <label class="form-check-label" for="terms">
                                    I agree to the 
                                    <a href="#" class="text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#termsModal">
                                        terms and conditions
                                    </a> *
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('patient.hospitals.search') }}" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                    <i class="fas fa-calendar-check me-1"></i> Book Appointment
                                </button>
                            </div>
                            <p class="text-center text-muted mt-3 mb-0">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    Your appointment will be pending until approved by the hospital.
                                    You will receive a confirmation email once approved.
                                </small>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                        <h5>What to Expect</h5>
                        <p class="mb-0">Bring ID proof and arrive 15 minutes early for registration.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                        <h5>Safety Measures</h5>
                        <p class="mb-0">Mask is mandatory. Maintain social distancing in waiting areas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-phone-alt fa-3x text-info mb-3"></i>
                        <h5>Need Help?</h5>
                        <p class="mb-0">Contact hospital directly at {{ $hospital->contact_phone }} for queries.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms and Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="termsModalLabel">
                    <i class="fas fa-file-contract me-2"></i> Terms and Conditions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 class="text-primary">Appointment Booking Terms:</h6>
                <ol>
                    <li>Appointments are subject to hospital approval and availability.</li>
                    <li>Please arrive 15 minutes before your scheduled appointment time.</li>
                    <li>Cancellations must be made at least 24 hours in advance to avoid penalties.</li>
                    <li>Bring valid government-issued ID proof and any relevant medical documents.</li>
                    <li>The hospital reserves the right to reschedule appointments based on availability and emergencies.</li>
                    <li>Late arrivals may result in appointment cancellation or rescheduling.</li>
                </ol>
                
                <h6 class="text-primary">COVID-19 Safety Protocol:</h6>
                <ul>
                    <li>Wear a mask at all times within the hospital premises.</li>
                    <li>Maintain social distancing (at least 6 feet) in waiting areas.</li>
                    <li>Report any COVID-19 symptoms (fever, cough, difficulty breathing) before your visit.</li>
                    <li>Use hand sanitizers provided at the entrance and throughout the facility.</li>
                    <li>Follow all guidelines provided by hospital staff during testing/vaccination procedures.</li>
                </ul>
                
                <h6 class="text-primary">Vaccination Specific Terms:</h6>
                <ul>
                    <li>Ensure you meet eligibility criteria for the selected vaccine.</li>
                    <li>Report any allergies or medical conditions before vaccination.</li>
                    <li>Wait for observation period as directed by healthcare professionals.</li>
                    <li>Keep your vaccination certificate safe for future reference.</li>
                </ul>
                
                <h6 class="text-primary">Privacy Policy:</h6>
                <ul>
                    <li>Your personal and medical information will be kept confidential.</li>
                    <li>Data will be used only for appointment management and healthcare purposes.</li>
                    <li>You may receive appointment reminders via SMS or email.</li>
                </ul>
                
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> By booking this appointment, you confirm that all information provided is accurate 
                    and complete. Providing false information may result in cancellation of services.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="document.getElementById('terms').checked = true">
                    <i class="fas fa-check me-1"></i> I Agree
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #vaccineInfo {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 8px;
        padding: 10px;
    }
    
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
@endpush

@push('scripts')
<script>
    // Initialize Select2
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Select Vaccine --',
            allowClear: true
        });
        
        // Initialize vaccine field based on saved value
        toggleVaccineField();
        
        // Update vaccine information when selection changes
        $('#vaccine_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const available = selectedOption.data('available');
            
            if (available !== undefined) {
                if (available <= 0) {
                    $('#vaccineInfo').html('<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>This vaccine is currently out of stock. Please select another.</span>');
                    $('#submitBtn').prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary');
                } else if (available <= 10) {
                    $('#vaccineInfo').html(`<span class="text-warning"><i class="fas fa-clock me-1"></i>Limited availability: Only ${available} doses left</span>`);
                    $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
                } else {
                    $('#vaccineInfo').html(`<span class="text-success"><i class="fas fa-check-circle me-1"></i>Available: ${available} doses in stock</span>`);
                    $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
                }
            } else {
                $('#vaccineInfo').html('Select the vaccine you want to receive');
                $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
            }
        });
    });

    // Toggle vaccine field based on appointment type
    function toggleVaccineField() {
        const type = document.getElementById('appointment_type').value;
        const vaccineField = document.getElementById('vaccineField');
        const vaccineSelect = document.getElementById('vaccine_id');
        
        if (type === 'vaccination') {
            vaccineField.style.display = 'block';
            vaccineSelect.required = true;
            $('#vaccine_id').select2();
        } else {
            vaccineField.style.display = 'none';
            vaccineSelect.required = false;
            vaccineSelect.value = '';
        }
    }
    
    // Form validation
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const type = document.getElementById('appointment_type').value;
        const vaccineId = document.getElementById('vaccine_id').value;
        const appointmentDate = document.getElementById('appointment_date').value;
        const appointmentTime = document.getElementById('appointment_time').value;
        const terms = document.getElementById('terms').checked;
        
        // Validate appointment type
        if (!type) {
            e.preventDefault();
            showAlert('Please select an appointment type.', 'warning');
            document.getElementById('appointment_type').focus();
            return false;
        }
        
        // Validate vaccine for vaccination appointments
        if (type === 'vaccination' && !vaccineId) {
            e.preventDefault();
            showAlert('Please select a vaccine for vaccination appointment.', 'warning');
            document.getElementById('vaccine_id').focus();
            return false;
        }
        
        // Validate date
        if (!appointmentDate) {
            e.preventDefault();
            showAlert('Please select an appointment date.', 'warning');
            return false;
        }
        
        const selectedDate = new Date(appointmentDate);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            e.preventDefault();
            showAlert('Please select a future date for your appointment.', 'warning');
            return false;
        }
        
        // Validate time
        if (!appointmentTime) {
            e.preventDefault();
            showAlert('Please select a preferred time slot.', 'warning');
            return false;
        }
        
        // Validate terms
        if (!terms) {
            e.preventDefault();
            showAlert('Please accept the terms and conditions to proceed.', 'warning');
            return false;
        }
        
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Booking...';
        submitBtn.disabled = true;
        
        return true;
    });
    
    function showAlert(message, type = 'warning') {
        // Remove existing alerts
        const existingAlert = document.querySelector('.custom-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Create alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show custom-alert`;
        alertDiv.innerHTML = `
            <i class="fas fa-exclamation-circle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert after the form
        document.getElementById('bookingForm').parentNode.insertBefore(alertDiv, document.getElementById('bookingForm'));
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
    
    // Set minimum date to tomorrow
    document.getElementById('appointment_date').min = new Date(Date.now() + 86400000).toISOString().split('T')[0];
    
    // Set maximum date to 60 days from now
    const maxDate = new Date();
    maxDate.setDate(maxDate.getDate() + 60);
    document.getElementById('appointment_date').max = maxDate.toISOString().split('T')[0];
    
    // Prevent past dates selection
    document.getElementById('appointment_date').addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            this.value = new Date(Date.now() + 86400000).toISOString().split('T')[0];
            showAlert('Please select a future date for your appointment.', 'warning');
        }
    });
</script>
@endpush