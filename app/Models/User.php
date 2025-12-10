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
        'gender',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ============ HELPER METHODS ============
    
    /**
     * Check if user is a patient
     */
    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }
    
    /**
     * Check if user is a hospital
     */
    public function isHospital(): bool
    {
        return $this->role === 'hospital';
    }
    
    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    /**
     * Check if user can book appointments
     */
    public function canBookAppointment(): bool
    {
        return $this->isPatient();
    }
    
    /**
     * Check if user can manage appointments
     */
    public function canManageAppointments(): bool
    {
        return $this->isAdmin() || $this->isHospital();
    }
    
    /**
     * Get user's readable role name
     */
    public function getRoleNameAttribute(): string
    {
        return match($this->role) {
            'patient' => 'Patient',
            'hospital' => 'Hospital Staff',
            'admin' => 'Administrator',
            default => ucfirst($this->role),
        };
    }

    // ============ RELATIONSHIPS ============
    
    /**
     * Get all appointments as patient
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }
    
    /**
     * Get hospital (for hospital users)
     */
    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }
    
    /**
     * Get test results (for patients)
     */
    public function testResults()
    {
        return $this->hasMany(TestResult::class, 'patient_id');
    }
    
    /**
     * Get vaccination records through appointments (for patients)
     */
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
    
    /**
     * Get only test appointments
     */
    public function testAppointments()
    {
        return $this->appointments()->where('type', 'test');
    }
    
    /**
     * Get only vaccination appointments
     */
    public function vaccinationAppointments()
    {
        return $this->appointments()->where('type', 'vaccination');
    }
    
    /**
     * Get pending appointments
     */
    public function pendingAppointments()
    {
        return $this->appointments()->where('status', 'pending');
    }
    
    /**
     * Get approved appointments
     */
    public function approvedAppointments()
    {
        return $this->appointments()->where('status', 'approved');
    }
    
    /**
     * Get completed appointments
     */
    public function completedAppointments()
    {
        return $this->appointments()->where('status', 'completed');
    }

    // ============ SCOPES ============
    
    public function scopePatients($query)
    {
        return $query->where('role', 'patient');
    }
    
    public function scopeHospitals($query)
    {
        return $query->where('role', 'hospital');
    }
    
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }
    
    // ============ ACCESSORS ============
    
    /**
     * Get user's age
     */
    public function getAgeAttribute()
    {
        if (!$this->dob) {
            return null;
        }
        
        return \Carbon\Carbon::parse($this->dob)->age;
    }
    
    /**
     * Get full address
     */
    public function getFullAddressAttribute()
    {
        $parts = [];
        
        if ($this->address) $parts[] = $this->address;
        if ($this->city) $parts[] = $this->city;
        if ($this->state) $parts[] = $this->state;
        if ($this->pincode) $parts[] = $this->pincode;
        
        return implode(', ', $parts);
    }
    
    /**
     * Get upcoming appointments
     */
    public function getUpcomingAppointmentsAttribute()
    {
        return $this->appointments()
            ->where('status', 'approved')
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();
    }
    
    /**
     * Get recent test results
     */
    public function getRecentTestResultsAttribute()
    {
        return $this->testResults()
            ->orderBy('test_date', 'desc')
            ->limit(5)
            ->get();
    }
    
    /**
     * Get recent vaccination records
     */
    public function getRecentVaccinationRecordsAttribute()
    {
        return $this->vaccinationRecords()
            ->orderBy('vaccination_date', 'desc')
            ->limit(5)
            ->get();
    }
}