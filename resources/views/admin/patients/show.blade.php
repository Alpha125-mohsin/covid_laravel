@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Patient Details - {{ $patient->name }}</h5>
                    <a href="{{ url('/admin/patients') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Patients
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-body text-center">
                                    <div class="avatar-lg mx-auto mb-3">
                                        <div class="avatar-title bg-light text-primary rounded-circle" style="width: 80px; height: 80px; font-size: 32px; line-height: 80px;">
                                            {{ $patient->getInitials() }}
                                        </div>
                                    </div>
                                    <h4>{{ $patient->name }}</h4>
                                    <p class="text-muted">Patient</p>
                                    <p class="mb-0">
                                        <span class="badge bg-success">Active</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Personal Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="30%">Name:</th>
                                            <td>{{ $patient->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $patient->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Phone:</th>
                                            <td>{{ $patient->phone ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Address:</th>
                                            <td>{{ $patient->address ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>City:</th>
                                            <td>{{ $patient->city ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>State:</th>
                                            <td>{{ $patient->state ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Pincode:</th>
                                            <td>{{ $patient->pincode ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td>{{ $patient->dob ? $patient->dob->format('d M Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td>{{ ucfirst($patient->gender ?? 'Not specified') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Registered On:</th>
                                            <td>{{ $patient->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $patient->updated_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    </table>
                                    
                                    <div class="mt-3">
                                        <a href="{{ url('/admin/patients/' . $patient->id . '/edit') }}" 
                                           class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit Patient
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection