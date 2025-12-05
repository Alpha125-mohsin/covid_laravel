<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'hospital_id',
        'vaccine_id',
        'type',
        'appointment_date',
        'appointment_time',
        'status',
        'reason'
    ];

    protected $casts = [
        'appointment_date' => 'date'
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }

    public function testResult()
    {
        return $this->hasOne(TestResult::class);
    }

    public function vaccinationRecord()
    {
        return $this->hasOne(VaccinationRecord::class);
    }
}