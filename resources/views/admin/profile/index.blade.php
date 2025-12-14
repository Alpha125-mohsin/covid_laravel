@extends('layouts.app')

@section('title', 'Admin Profile')

@section('content')
<div class="container mt-4">
    <!-- Profile Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-user-cog me-2"></i>Admin Profile</h4>
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-light btn-sm">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <img src="{{ auth()->user()->avatar ?? 'https://via.placeholder.com/150' }}" class="rounded-circle img-fluid" alt="Admin Avatar">
                </div>
                <div class="col-md-8">
                    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p><strong>Role:</strong> Admin</p>
                    <p><strong>Joined:</strong> {{ auth()->user()->created_at->format('d M Y') }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Users</h5>
                    <h3>{{ $stats['users'] ?? 0 }}</h3>
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Hospitals</h5>
                    <h3>{{ $stats['hospitals'] ?? 0 }}</h3>
                    <i class="fas fa-hospital fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Appointments</h5>
                    <h3>{{ $stats['appointments'] ?? 0 }}</h3>
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body text-center">
                    <h5>Pending Approvals</h5>
                    <h3>{{ $stats['pending'] ?? 0 }}</h3>
                    <i class="fas fa-clock fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Logins -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Logins</h5>
        </div>
        <div class="card-body">
            @if(!empty($recentLogins))
                <ul class="list-group list-group-flush">
                    @foreach($recentLogins as $login)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $login->ip_address }}
                            <span class="badge bg-primary">{{ $login->created_at->format('d M Y, h:i A') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted mb-0">No recent logins found.</p>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.patients') }}" class="btn btn-info w-100 py-3">
                        <i class="fas fa-users fa-2x mb-2"></i><br>Manage Users
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.hospitals') }}" class="btn btn-success w-100 py-3">
                        <i class="fas fa-hospital fa-2x mb-2"></i><br>Manage Hospitals
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.appointments') }}" class="btn btn-warning w-100 py-3">
                        <i class="fas fa-calendar-check fa-2x mb-2"></i><br>View Appointments
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports') }}" class="btn btn-primary w-100 py-3">
                        <i class="fas fa-file-alt fa-2x mb-2"></i><br>Generate Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
