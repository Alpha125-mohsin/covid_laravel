@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">My Profile</h4>
                    <div class="card-tools">
                        <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <div class="row">
                        <!-- Profile Info -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="avatar mb-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3498db&color=fff&size=150" 
                                             class="rounded-circle" width="150" height="150" alt="Profile">
                                    </div>
                                    <h4>{{ $user->name }}</h4>
                                    <p class="text-muted">{{ $user->email }}</p>
                                    <p class="mb-3">
                                        <span class="badge badge-success">Patient</span>
                                        <span class="badge badge-info">{{ ucfirst($user->status) }}</span>
                                    </p>
                                    <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Edit Profile
                                    </a>
                                    <a href="{{ route('password.change') }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-key"></i> Change Password
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Quick Stats</h6>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            Total Appointments
                                            <span class="badge badge-primary badge-pill">{{ $profileStats['total_appointments'] }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            Completed Appointments
                                            <span class="badge badge-success badge-pill">{{ $profileStats['completed_appointments'] }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            Test Results
                                            <span class="badge badge-info badge-pill">{{ $profileStats['test_results'] }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            Vaccination Records
                                            <span class="badge badge-warning badge-pill">{{ $profileStats['vaccination_records'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Profile Details -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Personal Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-sm">
                                                <tr>
                                                    <th width="40%">Full Name:</th>
                                                    <td>{{ $user->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Email:</th>
                                                    <td>{{ $user->email }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Phone:</th>
                                                    <td>{{ $user->phone ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Date of Birth:</th>
                                                    <td>{{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M, Y') : 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Gender:</th>
                                                    <td>{{ $user->gender ? ucfirst($user->gender) : 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Blood Group:</th>
                                                    <td>{{ $user->blood_group ?? 'Not provided' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-sm">
                                                <tr>
                                                    <th width="40%">Address:</th>
                                                    <td>{{ $user->address ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>City:</th>
                                                    <td>{{ $user->city ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>State:</th>
                                                    <td>{{ $user->state ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Pincode:</th>
                                                    <td>{{ $user->pincode ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Emergency Contact:</th>
                                                    <td>{{ $user->emergency_contact ?? 'Not provided' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Contact Name:</th>
                                                    <td>{{ $user->emergency_contact_name ?? 'Not provided' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Appointment History -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent Appointments</h5>
                                </div>
                                <div class="card-body">
                                    @if($profileStats['first_appointment'])
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>First Appointment:</strong><br>
                                            {{ $profileStats['first_appointment']->appointment_date->format('d M, Y') }}<br>
                                            <small class="text-muted">{{ $profileStats['first_appointment']->hospital->hospital_name }}</small></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Last Appointment:</strong><br>
                                            @if($profileStats['last_appointment'])
                                                {{ $profileStats['last_appointment']->appointment_date->format('d M, Y') }}<br>
                                                <small class="text-muted">{{ $profileStats['last_appointment']->hospital->hospital_name }}</small>
                                            @else
                                                No appointments yet
                                            @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <a href="{{ route('patient.appointments') }}" class="btn btn-outline-primary btn-sm">
                                            View All Appointments
                                        </a>
                                        <a href="{{ route('patient.medical-summary') }}" class="btn btn-outline-info btn-sm">
                                            View Medical Summary
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-center text-muted">No appointment history yet.</p>
                                    <div class="text-center">
                                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                                            <i class="fas fa-hospital"></i> Book Your First Appointment
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Account Actions -->
                            <div class="card mt-3">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">Danger Zone</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle"></i> Warning</h6>
                                        <p class="mb-2">Deleting your account is permanent and cannot be undone.</p>
                                        <p class="mb-0">All your appointments, test results, and vaccination records will be removed.</p>
                                    </div>
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteAccountModal">
                                        <i class="fas fa-trash"></i> Delete My Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('patient.account.delete') }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle"></i> This action cannot be undone!</h6>
                        <p class="mb-0">All your data will be permanently deleted.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Current Password *</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="confirm_delete" id="confirm_delete" 
                                   class="form-check-input" required>
                            <label class="form-check-label" for="confirm_delete">
                                I understand that this action is permanent and cannot be undone.
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete My Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection