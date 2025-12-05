@extends('layouts.app')

@section('title', 'Test Results - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-file-medical-alt me-2"></i> COVID Test Results</h2>
        <p class="text-muted">View your COVID-19 test results and history</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($results->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Test Date</th>
                        <th>Hospital</th>
                        <th>Result</th>
                        <th>Tested By</th>
                        <th>Certificate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $result)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $result->test_date->format('d M Y') }}<br>
                            <small class="text-muted">{{ $result->test_date->diffForHumans() }}</small>
                        </td>
                        <td>
                            <strong>{{ $result->appointment->hospital->hospital_name }}</strong><br>
                            <small class="text-muted">{{ $result->appointment->hospital->city }}</small>
                        </td>
                        <td>
                            @if($result->result == 'positive')
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Positive
                                </span>
                            @elseif($result->result == 'negative')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Negative
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-question-circle me-1"></i> Inconclusive
                                </span>
                            @endif
                        </td>
                        <td>{{ $result->tested_by }}</td>
                        <td>
                            @if($result->certificate_path)
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i> Download
                            </a>
                            @else
                            <span class="text-muted">Not available</span>
                            @endif
                        </td>
                    </tr>
                    
                    @if($result->notes)
                    <tr class="bg-light">
                        <td colspan="6">
                            <strong>Notes:</strong> {{ $result->notes }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-file-medical-alt fa-3x text-muted mb-3"></i>
            <h4>No Test Results Found</h4>
            <p class="text-muted">You haven't taken any COVID-19 tests yet.</p>
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i> Book a Test
            </a>
        </div>
        @endif
    </div>
</div>

<!-- COVID Guidelines -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-shield-virus me-2"></i> COVID-19 Safety Guidelines</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="text-center">
                    <i class="fas fa-hands-wash fa-2x text-primary mb-2"></i>
                    <h6>Wash Hands Regularly</h6>
                    <p class="text-muted small">Use soap and water or alcohol-based hand rub</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center">
                    <i class="fas fa-head-side-mask fa-2x text-success mb-2"></i>
                    <h6>Wear a Mask</h6>
                    <p class="text-muted small">Cover your nose and mouth in public places</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center">
                    <i class="fas fa-people-arrows fa-2x text-warning mb-2"></i>
                    <h6>Maintain Distance</h6>
                    <p class="text-muted small">Keep at least 1 meter distance from others</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection