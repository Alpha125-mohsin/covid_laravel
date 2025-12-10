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
        'doses_required',
        'interval_days',
        'total_doses',
        'available_doses',
        'description',
        'status',
        'price'
    ];

    // Relationships
    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'hospital_vaccine')
                    ->withPivot(['quantity', 'available_quantity', 'price'])
                    ->withTimestamps();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}