<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccinationRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'dose_number',
        'vaccination_date',
        'batch_number',
        'administered_by',
        'certificate_path',
        'side_effects'
    ];

    protected $casts = [
        'vaccination_date' => 'date',
    ];

    // Relationships
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Access appointment's patient
    

    // Access appointment's vaccine
  
}