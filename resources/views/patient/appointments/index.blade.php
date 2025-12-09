@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">My Appointments</h4>
                    <div class="card-tools">
                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Book New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('patient.appointments') }}" class="form-inline">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All Status</option>
                                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="type">Type</label>
                                            <select name="type" id="type" class="form-control">
                                                <option value="">All Types</option>
                                                <option value="test" {{ request('type') == 'test' ? 'selected' : '' }}>Test</option>
                                                <option value="vaccination" {{ request('type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="from_date">From Date</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" 
                                                   value="{{ request('from_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="to_date">To Date</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" 
                                                   value="{{ request('to_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-filter"></i> Filter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Appointments Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Hospital</th>
                                    <th>Type</th>
                                    <th>Vaccine</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointments as $appointment)
                                    <tr>
                                        <td>
                                            {{ $appointment->appointment_date->format('d M, Y') }}<br>
                                            <small class="text-muted">{{ $appointment->appointment_date->format('h:i A') }}</small>
                                        </td>
                                        <td>{{ $appointment->hospital->hospital_name }}</td>
                                        <td>
                                            <span class="badge badge-{{ $appointment->type == 'test' ? 'warning' : 'success' }}">
                                                {{ ucfirst($appointment->type) }}
                                            </span>
                                        </td>
                                        <td>{{ $appointment->vaccine->name ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'info',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger',
                                                    'rejected' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $statusColors[$appointment->status] ?? 'secondary' }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($appointment->reason, 30) ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if(in_array($appointment->status, ['pending', 'approved']))
                                                    <button type="button" class="btn btn-danger btn-sm cancel-appointment" 
                                                            data-id="{{ $appointment->id }}" title="Cancel Appointment">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                                
                                                @if($appointment->type == 'test' && $appointment->testResult)
                                                    <a href="{{ route('patient.test-results.show', $appointment->testResult->id) }}" 
                                                       class="btn btn-success btn-sm" title="View Test Result">
                                                        <i class="fas fa-file-medical"></i>
                                                    </a>
                                                @endif
                                                
                                                @if($appointment->type == 'vaccination' && $appointment->vaccinationRecord)
                                                    <a href="{{ route('patient.vaccination-records.show', $appointment->vaccinationRecord->id) }}" 
                                                       class="btn btn-primary btn-sm" title="View Vaccination Record">
                                                        <i class="fas fa-syringe"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <h5>No Appointments Found</h5>
                                                <p class="text-muted">You haven't booked any appointments yet.</p>
                                                <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                                                    <i class="fas fa-hospital"></i> Find Hospitals
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($appointments->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $appointments->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Appointment Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Appointment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="cancelForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cancellation_reason">Reason for Cancellation (Optional)</label>
                        <textarea name="cancellation_reason" id="cancellation_reason" 
                                  class="form-control" rows="3" 
                                  placeholder="Please provide a reason for cancellation..."></textarea>
                    </div>
                    <p class="text-danger">Are you sure you want to cancel this appointment?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No, Keep It</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Cancel appointment modal
        $('.cancel-appointment').click(function() {
            const appointmentId = $(this).data('id');
            const cancelUrl = "{{ route('patient.appointments.cancel', ':id') }}".replace(':id', appointmentId);
            $('#cancelForm').attr('action', cancelUrl);
            $('#cancelModal').modal('show');
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Set max date for to_date filter
        const today = new Date().toISOString().split('T')[0];
        $('#from_date, #to_date').attr('max', today);
        
        // Validate date range
        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });
    });
</script>
@endsection