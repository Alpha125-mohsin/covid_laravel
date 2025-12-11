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
        'status',
        'registration_certificate_path'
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
            ->withPivot(['quantity', 'available_quantity', 'price'])
            ->withTimestamps();
    }

    public function availableVaccines()
    {
        return $this->vaccines()
            ->wherePivot('available_quantity', '>', 0);
    }

    public function testResults()
    {
        return $this->hasManyThrough(
            TestResult::class,
            Appointment::class,
            'hospital_id', // Foreign key on appointments table
            'appointment_id', // Foreign key on test_results table
            'id', // Local key on hospitals table
            'id' // Local key on appointments table
        );
    }
    // app/Models/Hospital.php - Add these methods to the existing model

    public function services()
    {
        return $this->belongsToMany(Service::class, 'hospital_service')
            ->withPivot(['is_available', 'price', 'daily_capacity', 'opening_time', 'closing_time', 'schedule'])
            ->withTimestamps();
    }

    public function availableServices()
    {
        return $this->services()->wherePivot('is_available', true);
    }

    public function hasService($serviceName)
    {
        return $this->availableServices()
            ->where('name', $serviceName)
            ->exists();
    }

    public function getServiceAvailability($serviceName)
    {
        return $this->services()
            ->where('name', $serviceName)
            ->wherePivot('is_available', true)
            ->first();
    }

    public function scopeWithService($query, $serviceName)
    {
        return $query->whereHas('services', function ($q) use ($serviceName) {
            $q->where('name', $serviceName)->where('is_available', true);
        });
    }
    public function vaccinationRecords()
    {
        return $this->hasManyThrough(
            VaccinationRecord::class,
            Appointment::class,
            'hospital_id', // Foreign key on appointments table
            'appointment_id', // Foreign key on vaccination_records table
            'id', // Local key on hospitals table
            'id' // Local key on appointments table
        );
    }

    // Helper methods
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function getPendingAppointmentsCount()
    {
        return $this->appointments()->where('status', 'pending')->count();
    }

    public function getTodayAppointments()
    {
        return $this->appointments()
            ->whereDate('appointment_date', today())
            ->where('status', 'approved')
            ->with('patient')
            ->orderBy('appointment_time')
            ->get();
    }

    public function getStats()
    {
        return [
            'total_appointments' => $this->appointments()->count(),
            'pending_appointments' => $this->appointments()->where('status', 'pending')->count(),
            'completed_appointments' => $this->appointments()->where('status', 'completed')->count(),
            'total_patients' => User::where('role', 'patient')
                ->whereHas('appointments', function ($query) {
                    $query->where('hospital_id', $this->id);
                })
                ->distinct()
                ->count(),
            'test_results' => $this->testResults()->count(),
            'vaccination_records' => $this->vaccinationRecords()->count(),
        ];
    }
}
