@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Generate Reports</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.reports.generate') }}" id="reportForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Report Type -->
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label for="report_type" class="form-label"><strong>Report Type</strong></label>
                                    <select name="report_type" id="report_type" class="form-control" required>
                                        <option value="">Select Report Type</option>
                                        <option value="patients">Patients Report</option>
                                        <option value="hospitals">Hospitals Report</option>
                                        <option value="appointments">Appointments Report</option>
                                        <option value="tests">Test Results Report</option>
                                        <option value="vaccinations">Vaccination Report</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Period -->
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label for="period" class="form-label"><strong>Period</strong></label>
                                    <select name="period" id="period" class="form-control" required>
                                        <option value="">Select Period</option>
                                        <option value="today">Today</option>
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                        <option value="year">This Year</option>
                                        <option value="all">All Time</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Export Format -->
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label for="export_format" class="form-label"><strong>Export Format</strong></label>
                                    <select name="export_format" id="export_format" class="form-control" required>
                                        <option value="view">View in Browser</option>
                                        <option value="excel">Export as Excel (.xlsx)</option>
                                        <option value="pdf">Export as PDF (.pdf)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Generate Button -->
                        <div class="d-flex justify-content-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-file-alt"></i> Generate Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5 class="card-title">Patients</h5>
                            <h3 class="mb-0">{{ \App\Models\User::where('role', 'patient')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5 class="card-title">Hospitals</h5>
                            <h3 class="mb-0">{{ \App\Models\Hospital::count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5 class="card-title">Today Appointments</h5>
                            <h3 class="mb-0">{{ \App\Models\Appointment::whereDate('appointment_date', today())->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Vaccinations</h5>
                            <h3 class="mb-0">{{ \App\Models\VaccinationRecord::count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for form handling -->
<script>
document.getElementById('reportForm').addEventListener('submit', function(e) {
    const reportType = document.getElementById('report_type').value;
    const period = document.getElementById('period').value;
    const exportFormat = document.getElementById('export_format').value;
    
    if (!reportType || !period || !exportFormat) {
        e.preventDefault();
        alert('Please fill in all fields before generating the report.');
        return false;
    }
    
    // Show loading indicator
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
    submitBtn.disabled = true;
});
</script>
@endsection