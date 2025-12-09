@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-plus"></i> Book Appointment
                    </h4>
                    <a href="{{ route('patient.hospitals.search') }}" class="btn btn-light btn-sm float-right">
                        <i class="fas fa-arrow-left"></i> Back to Hospitals
                    </a>
                </div>
                <div class="card-body">
                    <!-- Hospital Information -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">{{ $hospital->hospital_name }}</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        {{ $hospital->address }}, {{ $hospital->city }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-phone"></i> {{ $hospital->contact_phone }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1">
                                        <i class="fas fa-user-md"></i> {{ $hospital->contact_person }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-id-card"></i> License: {{ $hospital->license_number }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Form -->
                    <form method="POST" action="{{ route('patient.hospitals.book-appointment', $hospital->id) }}" id="bookingForm">
                        @csrf

                        <div class="row">
                            <!-- Appointment Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Appointment Type *</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required onchange="toggleVaccineField()">
                                        <option value="">-- Select Type --</option>
                                        <option value="test" {{ old('type') == 'test' ? 'selected' : '' }}>COVID-19 Test</option>
                                        <option value="vaccination" {{ old('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Choose between COVID-19 test or vaccination</small>
                                </div>
                            </div>

                            <!-- Vaccine Selection (shown only for vaccination) -->
                            <div class="col-md-6" id="vaccineField" style="display: none;">
                                <div class="form-group">
                                    <label for="vaccine_id">Select Vaccine *</label>
                                    <select name="vaccine_id" id="vaccine_id" class="form-control @error('vaccine_id') is-invalid @enderror">
                                        <option value="">-- Select Vaccine --</option>
                                        @foreach($hospital->vaccines as $vaccine)
                                            <option value="{{ $vaccine->id }}" {{ old('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                                {{ $vaccine->name }} ({{ $vaccine->manufacturer }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vaccine_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Appointment Date -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appointment_date">Appointment Date *</label>
                                    <input type="date" name="appointment_date" id="appointment_date" 
                                           class="form-control @error('appointment_date') is-invalid @enderror" 
                                           value="{{ old('appointment_date') }}" 
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                           max="{{ date('Y-m-d', strtotime('+30 days')) }}" 
                                           required>
                                    @error('appointment_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Select a date (from tomorrow to 30 days ahead)</small>
                                </div>
                            </div>

                            <!-- Appointment Time -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appointment_time">Preferred Time</label>
                                    <input type="time" name="appointment_time" id="appointment_time" 
                                           class="form-control @error('appointment_time') is-invalid @enderror" 
                                           value="{{ old('appointment_time', '09:00') }}">
                                    @error('appointment_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Hospital hours: 9:00 AM - 5:00 PM</small>
                                </div>
                            </div>

                            <!-- Reason -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="reason">Reason for Appointment (Optional)</label>
                                    <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" 
                                              rows="3" placeholder="Please provide any relevant medical information or specific requirements...">{{ old('reason') }}</textarea>
                                    @error('reason')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Patient Information -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Your Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <p><strong>Name:</strong><br>{{ auth()->user()->name }}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><strong>Email:</strong><br>{{ auth()->user()->email }}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><strong>Phone:</strong><br>{{ auth()->user()->phone ?? 'Not provided' }}</p>
                                            </div>
                                        </div>
                                        <div class="alert alert-info mt-2">
                                            <small>
                                                <i class="fas fa-info-circle"></i>
                                                To update your information, visit 
                                                <a href="{{ route('patient.profile.edit') }}" class="alert-link">your profile</a>.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="col-md-12 mt-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                                           id="terms" name="terms" {{ old('terms') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" data-toggle="modal" data-target="#termsModal">terms and conditions</a> *
                                    </label>
                                    @error('terms')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-lg btn-block">
                                <i class="fas fa-calendar-check"></i> Book Appointment
                            </button>
                            <p class="text-center text-muted mt-2">
                                <small>Your appointment will be pending until approved by the hospital.</small>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terms and Conditions</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6>Appointment Booking Terms:</h6>
                <ol>
                    <li>Appointments are subject to hospital approval and availability.</li>
                    <li>Please arrive 15 minutes before your scheduled time.</li>
                    <li>Cancellations must be made at least 24 hours in advance.</li>
                    <li>Bring valid ID proof and any medical documents.</li>
                    <li>The hospital reserves the right to reschedule if needed.</li>
                </ol>
                
                <h6>COVID-19 Specific:</h6>
                <ul>
                    <li>Wear a mask at all times in the hospital premises.</li>
                    <li>Maintain social distancing in waiting areas.</li>
                    <li>Report any COVID-19 symptoms before your visit.</li>
                    <li>Follow hospital guidelines for testing/vaccination procedures.</li>
                </ul>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Important:</strong> By booking this appointment, you confirm that all information provided is accurate.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Toggle vaccine field based on appointment type
    function toggleVaccineField() {
        const type = document.getElementById('type').value;
        const vaccineField = document.getElementById('vaccineField');
        const vaccineSelect = document.getElementById('vaccine_id');
        
        if (type === 'vaccination') {
            vaccineField.style.display = 'block';
            vaccineSelect.required = true;
        } else {
            vaccineField.style.display = 'none';
            vaccineSelect.required = false;
            vaccineSelect.value = '';
        }
    }
    
    // Set default date to tomorrow
    document.addEventListener('DOMContentLoaded', function() {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const formattedDate = tomorrow.toISOString().split('T')[0];
        
        if (!document.getElementById('appointment_date').value) {
            document.getElementById('appointment_date').value = formattedDate;
        }
        
        // Initialize vaccine field
        toggleVaccineField();
        
        // Form validation
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const type = document.getElementById('type').value;
            const vaccineId = document.getElementById('vaccine_id').value;
            const appointmentDate = document.getElementById('appointment_date').value;
            const selectedDate = new Date(appointmentDate);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            // Check if date is in the past
            if (selectedDate < today) {
                e.preventDefault();
                alert('Please select a future date for your appointment.');
                return false;
            }
            
            // Check if vaccine is selected for vaccination type
            if (type === 'vaccination' && !vaccineId) {
                e.preventDefault();
                alert('Please select a vaccine for vaccination appointment.');
                document.getElementById('vaccineField').style.display = 'block';
                return false;
            }
            
            // Check terms acceptance
            const terms = document.getElementById('terms').checked;
            if (!terms) {
                e.preventDefault();
                alert('Please accept the terms and conditions.');
                return false;
            }
            
            return true;
        });
    });
</script>
@endsection