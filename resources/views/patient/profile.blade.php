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
                        <div class="col-md-4 text-center">
                            <div class="avatar mb-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3498db&color=fff&size=150" 
                                     class="rounded-circle" width="150" height="150" alt="Profile">
                            </div>
                            <h5>{{ $user->name }}</h5>
                            <p class="text-muted">{{ $user->email }}</p>
                        </div>
                        
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Full Name</th>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email Address</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{ $user->phone ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Date of Birth</th>
                                    <td>{{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M, Y') : 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $user->gender ? ucfirst($user->gender) : 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $user->address ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{ $user->city ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>State</th>
                                    <td>{{ $user->state ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Pincode</th>
                                    <td>{{ $user->pincode ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Account Created</th>
                                    <td>{{ $user->created_at->format('d M, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection