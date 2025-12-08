<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'manufacturer',
        'type',
        'description',
        'doses_required',
        'total_doses',
        'available_doses',
        'status'
    ];

    // Relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'hospital_vaccine')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}