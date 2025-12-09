@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">COVID-19 Test Results</h4>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('patient.test-results') }}" class="form-inline">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="result">Result</label>
                                            <select name="result" id="result" class="form-control">
                                                <option value="">All Results</option>
                                                <option value="positive" {{ request('result') == 'positive' ? 'selected' : '' }}>Positive</option>
                                                <option value="negative" {{ request('result') == 'negative' ? 'selected' : '' }}>Negative</option>
                                                <option value="inconclusive" {{ request('result') == 'inconclusive' ? 'selected' : '' }}>Inconclusive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="from_date">From Date</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" 
                                                   value="{{ request('from_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="to_date">To Date</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" 
                                                   value="{{ request('to_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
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

                    <!-- Statistics -->
                    @php
                        $positiveCount = $testResults->where('result', 'positive')->count();
                        $negativeCount = $testResults->where('result', 'negative')->count();
                        $inconclusiveCount = $testResults->where('result', 'inconclusive')->count();
                    @endphp
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-box bg-danger">
                                <span class="info-box-icon"><i class="fas fa-virus"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Positive Cases</span>
                                    <span class="info-box-number">{{ $positiveCount }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Negative Cases</span>
                                    <span class="info-box-number">{{ $negativeCount }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-question-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Inconclusive</span>
                                    <span class="info-box-number">{{ $inconclusiveCount }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test Results Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Test Date</th>
                                    <th>Hospital</th>
                                    <th>Result</th>
                                    <th>Tested By</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testResults as $result)
                                    <tr>
                                        <td>{{ $result->test_date->format('d M, Y') }}</td>
                                        <td>{{ $result->appointment->hospital->hospital_name }}</td>
                                        <td>
                                            @php
                                                $resultColors = [
                                                    'positive' => 'danger',
                                                    'negative' => 'success',
                                                    'inconclusive' => 'warning'
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $resultColors[$result->result] }}">
                                                {{ ucfirst($result->result) }}
                                            </span>
                                        </td>
                                        <td>{{ $result->tested_by }}</td>
                                        <td>{{ Str::limit($result->notes, 30) ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('patient.test-results.show', $result->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-success btn-sm download-result" 
                                                        data-id="{{ $result->id }}" title="Download Report">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-vial fa-3x text-muted mb-3"></i>
                                                <h5>No Test Results Found</h5>
                                                <p class="text-muted">You don't have any test results yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($testResults->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $testResults->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .info-box {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    .info-box.bg-danger .info-box-icon { background: #dc3545; }
    .info-box.bg-success .info-box-icon { background: #28a745; }
    .info-box.bg-warning .info-box-icon { background: #ffc107; }
    .info-box-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        margin-right: 15px;
    }
    .info-box-content {
        flex: 1;
    }
    .info-box-text {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .info-box-number {
        font-size: 24px;
        font-weight: bold;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Download test result
        $('.download-result').click(function() {
            const resultId = $(this).data('id');
            const downloadUrl = "{{ route('patient.test-results.download', ':id') }}".replace(':id', resultId);
            
            // Show loading
            $(this).html('<i class="fas fa-spinner fa-spin"></i>');
            
            // Redirect to download
            window.location.href = downloadUrl;
            
            // Reset button after 2 seconds
            setTimeout(() => {
                $(this).html('<i class="fas fa-download"></i>');
            }, 2000);
        });
        
        // Set max date for filters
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