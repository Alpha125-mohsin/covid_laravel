@extends('layouts.app')

@section('title', 'My Profile - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-user me-2"></i> My Profile</h2>
        <p class="text-muted">Manage your personal information and account settings</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px;">
                        <i class="fas fa-user fa-3x text-white"></i>
                    </div>
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                
                @php
                    // Get counts using the query builder instead of collection
                    $totalAppointments = $user->appointments()->count();
                    $completedAppointments = $user->appointments()->where('status', 'completed')->count();
                @endphp
                
                <div class="border-top pt-3 mt-3">
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="mb-1">{{ $totalAppointments }}</h5>
                            <small class="text-muted">Appointments</small>
                        </div>
                        <div class="col-6">
                            <h5 class="mb-1">{{ $completedAppointments }}</h5>
                            <small class="text-muted">Completed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i> Health Summary</h6>
            </div>
            <div class="card-body">
                @php
                    // Use query builder instead of collection for these counts
                    $testsTaken = $user->appointments()
                        ->where('type', 'test')
                        ->where('status', 'completed')
                        ->count();
                    
                    $vaccinationsTaken = $user->appointments()
                        ->where('type', 'vaccination')
                        ->where('status', 'completed')
                        ->count();
                    
                    $upcomingAppointments = $user->appointments()
                        ->where('status', 'approved')
                        ->where('appointment_date', '>=', date('Y-m-d'))
                        ->count();
                @endphp
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        COVID Tests Taken
                        <span class="badge bg-info rounded-pill">{{ $testsTaken }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Vaccinations Taken
                        <span class="badge bg-success rounded-pill">{{ $vaccinationsTaken }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Upcoming Appointments
                        <span class="badge bg-warning rounded-pill">{{ $upcomingAppointments }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-8 mb-4">
        <!-- Edit Profile Form -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Profile Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('patient.profile.update') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control @error('dob') is-invalid @enderror" 
                                   id="dob" name="dob" value="{{ old('dob', $user->dob ? $user->dob->format('Y-m-d') : '') }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-control @error('gender') is-invalid @enderror" 
                                    id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="pincode" class="form-label">Pincode</label>
                            <input type="text" class="form-control @error('pincode') is-invalid @enderror" 
                                   id="pincode" name="pincode" value="{{ old('pincode', $user->pincode) }}">
                            @error('pincode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city', $user->city) }}">
                            @error('city')
                                <div="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                   id="state" name="state" value="{{ old('state', $user->state) }}">
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Account Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Account Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Account Type:</strong></td>
                                <td class="text-capitalize">{{ $user->role }}</td>
                            </tr>
                            <tr>
                                <td><strong>Member Since:</strong></td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $user->updated_at->format('d M Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        @php
                            $testCount = $user->appointments()->where('type', 'test')->count();
                            $vaccinationCount = $user->appointments()->where('type', 'vaccination')->count();
                        @endphp
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Appointments:</strong></td>
                                <td>{{ $totalAppointments }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tests Taken:</strong></td>
                                <td>{{ $testCount }}</td>
                            </tr>
                            <tr>
                                <td><strong>Vaccinations:</strong></td>
                                <td>{{ $vaccinationCount }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set max date for DOB to today
    const dobInput = document.getElementById('dob');
    if (dobInput) {
        dobInput.max = new Date().toISOString().split('T')[0];
    }
    
    // Confirm before form submission
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to update your profile?')) {
                e.preventDefault();
            }
        });
    }
});
</script>
@endsection