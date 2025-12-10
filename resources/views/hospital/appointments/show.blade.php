<div class="card-footer">
    @if($appointment->status == 'approved')
        @if($appointment->type == 'test' && !$appointment->testResult)
            <a href="{{ route('hospital.test-results.create', $appointment) }}" 
               class="btn btn-primary">
                <i class="fas fa-vial"></i> Record Test Result
            </a>
        @endif
        
        @if($appointment->type == 'vaccination' && !$appointment->vaccinationRecord)
            <a href="{{ route('hospital.vaccinations.update.form', $appointment) }}" 
               class="btn btn-success">
                <i class="fas fa-syringe"></i> Update Vaccination
            </a>
        @endif
    @endif
    
    <a href="{{ route('hospital.appointments') }}" class="btn btn-secondary">
        Back to Appointments
    </a>
</div>