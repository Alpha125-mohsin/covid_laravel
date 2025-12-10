@extends('layouts.hospital')

@section('title', 'Approved Appointments')
@section('page-title', 'Approved Appointments')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Approved Appointments</h5>
            <div>
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search patient..." 
                           value="{{ request('search') }}">
                    <select name="type" class="form-control me-2">
                        <option value="">All Types</option>
                        <option value="test" {{ request('type') == 'test' ? 'selected' : '' }}>Test</option>
                        <option value="vaccination" {{ request('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        @if($appointments->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Type</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('hospital.patients.show', $appointment->patient) }}">
                                {{ $appointment->patient->name }}
                            </a><br>
                            <small>{{ $appointment->patient->phone }}</small>
                        </td>
                        <td>
                            @if($appointment->type == 'test')
                                <span class="badge bg-info">COVID Test</span>
                            @else
                                <span class="badge bg-success">Vaccination</span>
                                @if($appointment->vaccine)
                                    <br><small>{{ $appointment->vaccine->name }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{ $appointment->appointment_date }}<br>
                            {{ date('h:i A', strtotime($appointment->appointment_time)) }}
                        </td>
                        <td>
                            <span class="badge bg-success">Approved</span>
                        </td>
                        <td>
                            <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                               class="btn btn-sm btn-info">View</a>
                            @if($appointment->type == 'test')
                                <a href="{{ route('hospital.test-results.create', $appointment) }}" 
                                   class="btn btn-sm btn-primary">Record Test Result</a>
                            @else
                                <a href="{{ route('hospital.vaccinations.create', $appointment) }}" 
                                   class="btn btn-sm btn-primary">Record Vaccination</a>
                            @endif
                            <form action="{{ route('hospital.appointments.update-status', $appointment) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm btn-success" 
                                        onclick="return confirm('Mark as completed?')">Complete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $appointments->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
            <p class="text-muted">No approved appointments found.</p>
        </div>
        @endif
    </div>
</div>
@endsection