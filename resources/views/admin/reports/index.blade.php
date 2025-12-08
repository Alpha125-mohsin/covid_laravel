@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Generate Reports</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reports.generate') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Report Type</label>
                                <select name="report_type" class="form-select" required>
                                    <option value="">Select Report Type</option>
                                    <option value="test">COVID Test Reports</option>
                                    <option value="vaccination">Vaccination Reports</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Period</label>
                                <select name="period" class="form-select" required>
                                    <option value="">Select Period</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row" id="customRange" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Export Format</label>
                            <select name="export" class="form-select">
                                <option value="view">View in Browser</option>
                                <option value="excel">Export to Excel</option>
                                <option value="pdf">Export to PDF</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-2"></i> Generate Report
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelector('select[name="period"]').addEventListener('change', function() {
        const customRange = document.getElementById('customRange');
        if (this.value === 'custom') {
            customRange.style.display = 'flex';
        } else {
            customRange.style.display = 'none';
        }
    });
</script>
@endsection