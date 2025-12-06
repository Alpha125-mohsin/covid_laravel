@extends('layouts.app')

@section('title', 'Test Results - Patient')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-file-medical-alt me-2"></i> COVID Test Results</h2>
            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
        <p class="text-muted">View your COVID-19 test results and vaccination suggestions</p>
    </div>
</div>

@if($results->count() > 0)
    @foreach($results as $result)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center
            {{ $result->result == 'positive' ? 'bg-danger text-white' : 
               ($result->result == 'negative' ? 'bg-success text-white' : 'bg-warning text-dark') }}">
            <div>
                <h5 class="mb-0">
                    <i class="fas fa-vial me-2"></i>
                    COVID-19 Test Report
                    @if($result->result == 'positive')
                        <span class="badge bg-light text-danger ms-2">POSITIVE</span>
                    @elseif($result->result == 'negative')
                        <span class="badge bg-light text-success ms-2">NEGATIVE</span>
                    @else
                        <span class="badge bg-light text-warning ms-2">INCONCLUSIVE</span>
                    @endif
                </h5>
            </div>
            <span class="badge bg-light text-dark">
                {{ $result->test_date->format('d M Y') }}
            </span>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-hospital me-2 text-primary"></i> Hospital Information</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Hospital:</strong></td>
                            <td>{{ $result->appointment->hospital->hospital_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $result->appointment->hospital->address }}, {{ $result->appointment->hospital->city }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tested By:</strong></td>
                            <td>{{ $result->tested_by }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h6><i class="fas fa-info-circle me-2 text-info"></i> Test Details</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Test Date:</strong></td>
                            <td>{{ $result->test_date->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Result Date:</strong></td>
                            <td>{{ $result->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Result Status:</strong></td>
                            <td>
                                @if($result->result == 'positive')
                                    <span class="badge bg-danger">Positive</span>
                                @elseif($result->result == 'negative')
                                    <span class="badge bg-success">Negative</span>
                                @else
                                    <span class="badge bg-warning">Inconclusive</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($result->notes)
            <div class="border-top pt-3 mt-3">
                <h6><i class="fas fa-sticky-note me-2 text-secondary"></i> Doctor's Notes</h6>
                <p class="mb-0">{{ $result->notes }}</p>
            </div>
            @endif
            
            <!-- Vaccination Suggestion based on Test Result -->
            <div class="border-top pt-3 mt-3">
                <h6><i class="fas fa-lightbulb me-2 text-warning"></i> Vaccination Suggestion</h6>
                @if($result->result == 'positive')
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i> Important Recommendation</h6>
                    <p class="mb-2"><strong>Based on your POSITIVE test result:</strong></p>
                    <ul class="mb-0">
                        <li>Please isolate yourself immediately and follow local health guidelines</li>
                        <li>Consult with a healthcare provider for medical advice</li>
                        <li>Wait until you have fully recovered and completed the recommended isolation period</li>
                        <li>Get medical clearance before considering vaccination</li>
                        <li>Typically, you should wait 90 days after recovery before getting vaccinated</li>
                    </ul>
                </div>
                @elseif($result->result == 'negative')
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle me-2"></i> Recommendation</h6>
                    <p class="mb-2"><strong>Based on your NEGATIVE test result:</strong></p>
                    <ul class="mb-0">
                        <li>You are currently not infected with COVID-19</li>
                        <li>You are eligible to receive COVID-19 vaccination</li>
                        <li>Consider booking a vaccination appointment to protect yourself</li>
                        <li>Continue following COVID-19 safety precautions</li>
                        <li>Get vaccinated as per the recommended schedule</li>
                    </ul>
                    <div class="mt-3">
                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-success">
                            <i class="fas fa-syringe me-2"></i> Book Vaccination Appointment
                        </a>
                    </div>
                </div>
                @else
                <div class="alert alert-info">
                    <h6><i class="fas fa-question-circle me-2"></i> Recommendation</h6>
                    <p class="mb-2"><strong>Based on your INCONCLUSIVE test result:</strong></p>
                    <ul class="mb-0">
                        <li>The test result was unclear and needs to be repeated</li>
                        <li>Please schedule another test for accurate results</li>
                        <li>Consult with a healthcare provider for guidance</li>
                        <li>Follow COVID-19 safety precautions until you get a clear result</li>
                        <li>Vaccination can be considered after getting a clear negative result</li>
                    </ul>
                    <div class="mt-3">
                        <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                            <i class="fas fa-vial me-2"></i> Book Another Test
                        </a>
                    </div>
                </div>
                @endif
            </div>
            
            @if($result->certificate_path)
            <div class="border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-certificate me-2 text-success"></i> Test Certificate</h6>
                    <a href="#" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-download me-2"></i> Download Certificate
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endforeach
@else
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-file-medical-alt fa-4x text-muted mb-4"></i>
        <h4>No Test Results Found</h4>
        <p class="text-muted mb-4">You haven't taken any COVID-19 tests yet.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('patient.hospitals.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i> Find Testing Centers
            </a>
            <a href="{{ route('patient.appointments') }}" class="btn btn-outline-primary">
                <i class="fas fa-calendar-alt me-2"></i> Check Appointments
            </a>
        </div>
    </div>
</div>
@endif

<!-- COVID Safety Guidelines -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-shield-virus me-2"></i> COVID-19 Safety Guidelines</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-hands-wash fa-2x text-primary mb-2"></i>
                    <h6>Wash Hands</h6>
                    <p class="text-muted small">Use soap and water or alcohol-based hand rub</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-head-side-mask fa-2x text-success mb-2"></i>
                    <h6>Wear a Mask</h6>
                    <p class="text-muted small">Cover your nose and mouth in public places</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-people-arrows fa-2x text-warning mb-2"></i>
                    <h6>Social Distance</h6>
                    <p class="text-muted small">Keep at least 1 meter distance from others</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-syringe fa-2x text-danger mb-2"></i>
                    <h6>Get Vaccinated</h6>
                    <p class="text-muted small">Protect yourself and others from severe illness</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-sm td {
        padding: 0.5rem;
        border-top: 1px solid #dee2e6;
    }
    
    .table-sm tr:first-child td {
        border-top: none;
    }
</style>
@endsection