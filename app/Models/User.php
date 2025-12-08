<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'dob',
        'gender'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'dob' => 'date'
    ];

    // ✅ Relationships - FIXED: Removed undefined relationships
    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    // ✅ Add these relationships only if the models exist
   public function testResults()
{
    return $this->hasManyThrough(
        TestResult::class,
        Appointment::class,
        'patient_id',
        'appointment_id',
        'id',
        'id'
    );
}


 public function vaccinationRecords()
{
    return $this->hasManyThrough(
        VaccinationRecord::class,   // Final model
        Appointment::class,         // Intermediate model
        'patient_id',               // FK on appointments table linking to users
        'appointment_id',           // FK on vaccination_records table linking to appointments
        'id',                       // Local key on users
        'id'                        // Local key on appointments
    );
}


    // Role check methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHospital()
    {
        return $this->role === 'hospital';
    }

    public function isPatient()
    {
        return $this->role === 'patient';
    }

    // ✅ Helper method to get user initials for avatar
    public function getInitials()
    {
        $initials = '';
        $words = explode(' ', $this->name);
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
                if (strlen($initials) >= 2) break;
            }
        }
        
        return $initials ?: 'U';
    }
}