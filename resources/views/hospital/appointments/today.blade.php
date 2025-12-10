@extends('layouts.hospital')

@section('title', "Today's Appointments")
@section('page-title', "Today's Appointments")

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Today's Appointments ({{ date('F d, Y') }})</h5>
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
                        <th>Time</th>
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
                        <td>{{ date('h:i A', strtotime($appointment->appointment_time)) }}</td>
                        <td>
                            <span class="badge bg-success">Approved</span>
                        </td>
                        <td>
                            <a href="{{ route('hospital.appointments.show', $appointment) }}" 
                               class="btn btn-sm btn-info">View</a>
                            @if($appointment->type == 'test')
                                <a href="{{ route('hospital.test-results.create', $appointment) }}" 
                                   class="btn btn-sm btn-primary">Record Test</a>
                            @else
                                <a href="{{ route('hospital.vaccinations.create', $appointment) }}" 
                                   class="btn btn-sm btn-primary">Record Vaccination</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-calendar-day fa-3x text-muted mb-3"></i>
            <p class="text-muted">No appointments scheduled for today.</p>
        </div>
        @endif
    </div>
</div>
@endsection