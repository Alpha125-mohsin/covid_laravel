<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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
        'gender',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'dob' => 'date',
    ];

    /**
     * Relationships
     */

    // Appointments as patient
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    // Test results as patient
    public function testResults()
    {
        return $this->hasMany(TestResult::class, 'patient_id');
    }

    // Vaccination records through appointments
    public function vaccinationRecords()
    {
        return $this->hasManyThrough(
            VaccinationRecord::class,
            Appointment::class,
            'patient_id', // Foreign key on appointments table
            'appointment_id', // Foreign key on vaccination_records table
            'id', // Local key on users table
            'id' // Local key on appointments table
        );
    }

    // Hospital relationship (if user is a hospital)
    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }

    /**
     * Scope methods
     */

    // Scope for patients
    public function scopePatients($query)
    {
        return $query->where('role', 'patient');
    }

    // Scope for hospitals
    public function scopeHospitals($query)
    {
        return $query->where('role', 'hospital');
    }

    // Scope for admins
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // Scope for active users
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Helper methods
     */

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

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function getAgeAttribute()
    {
        return $this->dob ? $this->dob->age : null;
    }

    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->pincode
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get upcoming appointments
     */
    public function upcomingAppointments()
    {
        return $this->appointments()
            ->where('status', 'approved')
            ->whereDate('appointment_date', '>=', now())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
    }

    /**
     * Get pending appointments
     */
    public function pendingAppointments()
    {
        return $this->appointments()
            ->where('status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
    }

    /**
     * Get completed appointments
     */
    public function completedAppointments()
    {
        return $this->appointments()
            ->where('status', 'completed')
            ->orderBy('appointment_date', 'desc');
    }

    /**
     * Check if user has recent test
     */
    public function hasRecentTest()
    {
        return $this->testResults()
            ->whereDate('test_date', '>=', now()->subDays(14))
            ->exists();
    }

    /**
     * Get vaccination status
     */
    public function vaccinationStatus()
    {
        $vaccinationAppointments = $this->appointments()
            ->where('appointment_type', 'vaccination')
            ->where('status', 'completed')
            ->count();

        if ($vaccinationAppointments >= 2) {
            return 'Fully Vaccinated';
        } elseif ($vaccinationAppointments == 1) {
            return 'Partially Vaccinated';
        } else {
            return 'Not Vaccinated';
        }
    }

    /**
     * Get latest test result
     */
    public function latestTestResult()
    {
        return $this->testResults()
            ->latest('test_date')
            ->first();
    }

    /**
     * Check if user can book appointment
     */
    public function canBookAppointment()
    {
        // Check if user is active and patient
        if (!$this->isActive() || !$this->isPatient()) {
            return false;
        }

        // Check if user has too many pending appointments
        $pendingCount = $this->appointments()
            ->where('status', 'pending')
            ->count();

        return $pendingCount < 3; // Max 3 pending appointments
    }
}