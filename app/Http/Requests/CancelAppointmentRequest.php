<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelAppointmentRequest extends FormRequest
{
    public function authorize()
    {
        // Check if user owns the appointment
        $appointment = $this->route('appointment');
        return $appointment && $appointment->patient_id === auth()->id();
    }
    
    public function rules()
    {
        return [
            'cancellation_reason' => 'nullable|string|max:500',
        ];
    }
}