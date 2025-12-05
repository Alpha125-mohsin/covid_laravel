<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hospital_name',
        'license_number',
        'contact_person',
        'contact_phone',
        'address',
        'city',
        'state',
        'pincode',
        'latitude',
        'longitude',
        'status'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function vaccines()
    {
        return $this->belongsToMany(Vaccine::class, 'hospital_vaccine')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    public function getAvailableVaccines()
    {
        return $this->vaccines()->where('status', 'available')->get();
    }
}