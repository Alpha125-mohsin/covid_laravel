@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">COVID Test Results</h4>
                    <div class="card-tools">
                        <form method="GET" action="{{ route('hospital.test-results') }}" class="form-inline">
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <input type="text" name="search" class="form-control float-right" 
                                       placeholder="Search by patient name, email..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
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
                    
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Appointment Date</th>
                                    <th>Test Date</th>
                                    <th>Result</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointments as $appointment)
                                    <tr>
                                        <td>{{ $loop->iteration + (($appointments->currentPage() - 1) * $appointments->perPage()) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($appointment->patient->name) }}&background=007bff&color=fff&size=32" 
                                                         class="rounded-circle" alt="Patient Avatar">
                                                </div>
                                                <div>
                                                    <strong>{{ $appointment->patient->name }}</strong><br>
                                                    <small class="text-muted">{{ $appointment->patient->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $appointment->appointment_date->format('d M, Y') }}</td>
                                        <td>
                                            @if($appointment->testResult)
                                                {{ $appointment->testResult->test_date->format('d M, Y') }}
                                            @else
                                                <span class="text-muted">Not tested yet</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($appointment->testResult)
                                                @php
                                                    $resultColors = [
                                                        'positive' => 'danger',
                                                        'negative' => 'success',
                                                        'inconclusive' => 'warning'
                                                    ];
                                                @endphp
                                                <span class="badge badge-{{ $resultColors[$appointment->testResult->result] ?? 'secondary' }}">
                                                    {{ ucfirst($appointment->testResult->result) }}
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">Pending</span>
                                            @endif
                                        </td>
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
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('hospital.appointments.show', $appointment->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Appointment">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($appointment->testResult)
                                                    <a href="#" class="btn btn-success btn-sm" title="Result Already Added">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('hospital.test-results.create', $appointment->id) }}" 
                                                       class="btn btn-primary btn-sm" title="Add Test Result">
                                                        <i class="fas fa-plus"></i> Add Result
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-vial fa-3x text-muted mb-3"></i>
                                                <h5>No Test Appointments Found</h5>
                                                <p class="text-muted">Approved test appointments will appear here.</p>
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
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Confirmation for actions
        $('.btn-danger').click(function(e) {
            if (!confirm('Are you sure you want to delete this test result?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection