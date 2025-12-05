<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'result',
        'notes',
        'test_date',
        'tested_by',
        'certificate_path'
    ];

    protected $casts = [
        'test_date' => 'date'
    ];

    // Relationships
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}