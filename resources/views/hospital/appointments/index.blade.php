@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-calendar-alt"></i> Appointments</h2>
        <p class="text-muted">Manage patient appointments</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Type</th>
                        <th>Date & Time</th>
                        <th>Vaccine</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $appointment->patient->name }}</td>
                        <td>
                            <span class="badge bg-{{ $appointment->type == 'test' ? 'info' : 'success' }}">
                                {{ ucfirst($appointment->type) }}
                            </span>
                        </td>
                        <td>
                            {{ $appointment->appointment_date->format('d M Y') }}
                            <br>
                            <small class="text-muted">{{ $appointment->appointment_time }}</small>
                        </td>
                        <td>
                            @if($appointment->vaccine)
                                {{ $appointment->vaccine->name }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $appointment->status }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if($appointment->status == 'pending')
                                    <form action="{{ route('hospital.appointments.status', $appointment->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success btn-sm" 
                                                onclick="return confirm('Approve this appointment?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('hospital.appointments.status', $appointment->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Reject this appointment?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($appointment->status == 'approved' && $appointment->type == 'test')
                                    <a href="{{ route('hospital.test-results.create', $appointment->id) }}" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-file-medical"></i> Add Result
                                    </a>
                                @endif
                                
                                @if($appointment->status == 'approved' && $appointment->type == 'vaccination')
                                    <a href="{{ route('hospital.vaccinations.create', $appointment->id) }}" 
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-syringe"></i> Record Vaccination
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
@endsection