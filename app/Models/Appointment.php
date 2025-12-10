<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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
        'reason',
        'notes',
    ];

    // Add date casting
    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    // ============ HELPER METHODS ============
    
    /**
     * Check if appointment can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'approved']);
    }
    
    /**
     * Check if appointment can be approved
     */
    public function canBeApproved(): bool
    {
        return $this->status === 'pending';
    }
    
    /**
     * Check if appointment can be rejected
     */
    public function canBeRejected(): bool
    {
        return in_array($this->status, ['pending', 'approved']);
    }
    
    /**
     * Check if appointment is upcoming
     */
    public function isUpcoming(): bool
    {
        $appointmentDateTime = $this->getAppointmentDateTime();
        return $this->status === 'approved' && $appointmentDateTime->isFuture();
    }
    
    /**
     * Check if appointment is today
     */
    public function isToday(): bool
    {
        return $this->appointment_date->isToday();
    }
    
    /**
     * Get Carbon instance of appointment date
     */
    public function getAppointmentDateAttribute()
    {
        return $this->asDateTime($this->attributes['appointment_date']);
    }
    
    /**
     * Get formatted appointment date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->appointment_date->format('d M, Y');
    }
    
    /**
     * Get formatted appointment date without comma
     */
    public function getFormattedDateSimpleAttribute(): string
    {
        return $this->appointment_date->format('d M Y');
    }
    
    /**
     * Get formatted appointment time
     */
    public function getFormattedTimeAttribute(): string
    {
        return Carbon::parse($this->appointment_time)->format('h:i A');
    }
    
    /**
     * Get appointment date and time as Carbon instance
     */
    public function getAppointmentDateTime()
    {
        return Carbon::parse($this->appointment_date->format('Y-m-d') . ' ' . $this->appointment_time);
    }
    
    /**
     * Get full formatted date and time
     */
    public function getFullDateTimeAttribute(): string
    {
        return $this->formatted_date . ' at ' . $this->formatted_time;
    }
    
    /**
     * Get appointment type label
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'test' => 'COVID Test',
            'vaccination' => 'Vaccination',
            default => ucfirst($this->type),
        };
    }
    
    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'completed' => 'bg-info',
            'cancelled' => 'bg-secondary',
            default => 'bg-secondary',
        };
    }
    
    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    // ============ SCOPES ============
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
    
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
    
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    
    public function scopeTest($query)
    {
        return $query->where('type', 'test');
    }
    
    public function scopeVaccination($query)
    {
        return $query->where('type', 'vaccination');
    }
    
    public function scopeToday($query)
    {
        return $query->whereDate('appointment_date', today());
    }
    
    public function scopeUpcoming($query)
    {
        return $query->whereDate('appointment_date', '>=', today())
                    ->where('status', 'approved')
                    ->orderBy('appointment_date')
                    ->orderBy('appointment_time');
    }
    
    public function scopePast($query)
    {
        return $query->whereDate('appointment_date', '<', today())
                    ->orWhere(function($q) {
                        $q->whereDate('appointment_date', today())
                          ->whereTime('appointment_time', '<', now()->format('H:i:s'));
                    })
                    ->orderBy('appointment_date', 'desc')
                    ->orderBy('appointment_time', 'desc');
    }
}