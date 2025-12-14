<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'hospital_id' => 'required|exists:hospitals,id',
            'type' => 'required|in:test,vaccination',
            'vaccine_id' => 'required_if:type,vaccination|exists:vaccines,id',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'reason' => 'nullable|string|max:500',
        ];
    }
}