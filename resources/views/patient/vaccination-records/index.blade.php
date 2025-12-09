@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vaccination Records</h4>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('patient.vaccination-records') }}" class="form-inline">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="vaccine_id">Vaccine</label>
                                            <select name="vaccine_id" id="vaccine_id" class="form-control">
                                                <option value="">All Vaccines</option>
                                                @foreach($vaccines as $vaccine)
                                                    <option value="{{ $vaccine->id }}" {{ request('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                                        {{ $vaccine->name }}
                                                    </option>
                                                @endforeach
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
                        $totalDoses = $vaccinationRecords->count();
                        $uniqueVaccines = $vaccinationRecords->unique('appointment.vaccine_id')->count();
                        $latestVaccination = $vaccinationRecords->first();
                    @endphp
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-box bg-primary">
                                <span class="info-box-icon"><i class="fas fa-syringe"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Doses</span>
                                    <span class="info-box-number">{{ $totalDoses }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-pills"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Vaccine Types</span>
                                    <span class="info-box-number">{{ $uniqueVaccines }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Latest Dose</span>
                                    <span class="info-box-number">
                                        @if($latestVaccination)
                                            {{ $latestVaccination->vaccination_date->format('d M') }}
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vaccination Records Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Vaccination Date</th>
                                    <th>Vaccine</th>
                                    <th>Dose</th>
                                    <th>Hospital</th>
                                    <th>Batch No.</th>
                                    <th>Administered By</th>
                                    <th>Side Effects</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vaccinationRecords as $record)
                                    <tr>
                                        <td>{{ $record->vaccination_date->format('d M, Y') }}</td>
                                        <td>{{ $record->appointment->vaccine->name }}</td>
                                        <td>
                                            <span class="badge badge-primary">
                                                Dose {{ $record->dose_number }}
                                            </span>
                                        </td>
                                        <td>{{ $record->appointment->hospital->hospital_name }}</td>
                                        <td><code>{{ $record->batch_number }}</code></td>
                                        <td>{{ $record->administered_by }}</td>
                                        <td>{{ Str::limit($record->side_effects, 20) ?? 'None' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('patient.vaccination-records.show', $record->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-success btn-sm download-certificate" 
                                                        data-id="{{ $record->id }}" title="Download Certificate">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                                                <h5>No Vaccination Records Found</h5>
                                                <p class="text-muted">You haven't taken any vaccinations yet.</p>
                                                <a href="{{ route('patient.hospitals.search', ['service_type' => 'vaccination']) }}" 
                                                   class="btn btn-primary">
                                                    <i class="fas fa-calendar-plus"></i> Book Vaccination
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($vaccinationRecords->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $vaccinationRecords->withQueryString()->links() }}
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
    .info-box.bg-primary .info-box-icon { background: #007bff; }
    .info-box.bg-info .info-box-icon { background: #17a2b8; }
    .info-box.bg-success .info-box-icon { background: #28a745; }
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
        // Download certificate
        $('.download-certificate').click(function() {
            const recordId = $(this).data('id');
            const downloadUrl = "{{ route('patient.vaccination-records.download', ':id') }}".replace(':id', recordId);
            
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