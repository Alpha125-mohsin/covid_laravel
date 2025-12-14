<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Hospital;
use App\Models\Vaccine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class AppointmentController extends Controller
{
    public function create(Hospital $hospital)
    {
        // Debug: Check hospital data
        // dd($hospital->id, $hospital->hospital_name, $hospital->status);

        // Check if hospital is approved (ignore case/whitespace)
        if (strtolower(trim($hospital->status)) !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved for appointments.');
        }

        $availableVaccines = $hospital->availableVaccines()->get();
        
        return view('patient.appointments.create', compact('hospital', 'availableVaccines'));
    }

public function pending(Request $request)
{
    $appointments = Appointment::with(['patient', 'hospital'])
        ->where('status', 'pending')
        ->paginate(10); // ✅ important

    $hospitals = Hospital::all();

    return view('admin.appointments.pending', compact('appointments', 'hospitals'));
}


    public function store(Request $request)
    {
        // Log the request for debugging
        Log::info('Appointment booking request:', $request->all());
        
        $validated = $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'vaccine_id' => 'nullable|exists:vaccines,id',
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'nullable|string|max:500',
            'terms' => 'required|accepted',
        ]);

        // Check if user is patient
        if (Auth::user()->role !== 'patient') {
            Log::warning('Non-patient trying to book appointment', [
                'user_id' => Auth::id(), 
                'role' => Auth::user()->role
            ]);
            return redirect()->back()->with('error', 'Only patients can book appointments.');
        }

        // Check hospital status
        $hospital = Hospital::findOrFail($validated['hospital_id']);
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved.');
        }

        // For vaccination appointments, check vaccine availability
        if ($validated['type'] === 'vaccination') {
            if (empty($validated['vaccine_id'])) {
                return redirect()->back()->with('error', 'Please select a vaccine for vaccination appointment.');
            }
            
            $vaccine = Vaccine::findOrFail($validated['vaccine_id']);
            
            // Check if hospital has this vaccine
            $hospitalVaccine = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first();
            
            if (!$hospitalVaccine) {
                return redirect()->back()->with('error', 'Selected vaccine is not available at this hospital.');
            }
            
            if ($hospitalVaccine->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Selected vaccine is out of stock at this hospital.');
            }
        }

        // Check for existing appointment at same time
        $existingAppointment = Appointment::where('patient_id', Auth::id())
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingAppointment) {
            return redirect()->back()->with('error', 'You already have an appointment at this time.');
        }

        try {
            $appointment = Appointment::create([
                'patient_id' => Auth::id(),
                'hospital_id' => $validated['hospital_id'],
                'vaccine_id' => $validated['type'] === 'vaccination' ? $validated['vaccine_id'] : null,
                'type' => $validated['type'],
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'reason' => $validated['reason'] ?? null,
                'status' => 'pending',
            ]);

            Log::info('Appointment created successfully', [
                'appointment_id' => $appointment->id,
                'user_id' => Auth::id()
            ]);

            // Decrease vaccine quantity if vaccination
            if ($validated['type'] === 'vaccination' && isset($validated['vaccine_id'])) {
                $hospital->vaccines()->updateExistingPivot($validated['vaccine_id'], [
                    'available_quantity' => $hospitalVaccine->pivot->available_quantity - 1
                ]);
            }

            return redirect()->route('patient.appointments.show', $appointment)
                ->with('success', 'Appointment booked successfully! It will be approved by the hospital.');
                
        } catch (\Exception $e) {
            Log::error('Failed to create appointment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            return redirect()->back()
                ->with('error', 'Failed to book appointment. Please try again.')
                ->withInput();
        }
    }

    public function show(Appointment $appointment)
    {
        $user = Auth::user();
        
        // Check authorization based on user role
        if ($user->role === 'patient' && $appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }
        
        if ($user->role === 'hospital') {
            $hospital = $user->hospital;
            if (!$hospital || $appointment->hospital_id !== $hospital->id) {
                abort(403, 'Unauthorized access.');
            }
        }
        
        // For admin, allow access to all appointments

        return view('appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        
        // Check authorization
        if ($user->role !== 'admin' && $appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment can be cancelled
        if ($appointment->status === 'completed' || $appointment->status === 'cancelled') {
            return redirect()->back()->with('error', 'This appointment cannot be cancelled.');
        }

        try {
            $appointment->update([
                'status' => 'cancelled',
                'reason' => $request->input('reason') ?? 'Cancelled by user'
            ]);

            // If it was a vaccination appointment, restore vaccine quantity
            if ($appointment->type === 'vaccination' && $appointment->vaccine_id) {
                $hospital = $appointment->hospital;
                $vaccinePivot = $hospital->vaccines()
                    ->where('vaccine_id', $appointment->vaccine_id)
                    ->first();
                
                if ($vaccinePivot) {
                    $hospital->vaccines()->updateExistingPivot($appointment->vaccine_id, [
                        'available_quantity' => $vaccinePivot->pivot->available_quantity + 1
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Appointment cancelled successfully.');
            
        } catch (\Exception $e) {
            Log::error('Failed to cancel appointment', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to cancel appointment.');
        }
    }

    public function approve(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        
        // Check if user is hospital
        if ($user->role !== 'hospital') {
            abort(403, 'Unauthorized action.');
        }
        
        // Get hospital associated with user
        $hospital = $user->hospital;
        
        if (!$hospital || $appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment is already approved
        if ($appointment->status === 'approved') {
            return redirect()->back()->with('error', 'Appointment is already approved.');
        }

        // For vaccination appointments, check and reserve vaccine
        if ($appointment->type === 'vaccination' && $appointment->vaccine_id) {
            $vaccinePivot = $hospital->vaccines()
                ->where('vaccine_id', $appointment->vaccine_id)
                ->first();
            
            if (!$vaccinePivot) {
                return redirect()->back()->with('error', 'Vaccine not available in hospital inventory.');
            }
            
            if ($vaccinePivot->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Vaccine out of stock. Cannot approve appointment.');
            }

            // Reserve vaccine
            $hospital->vaccines()->updateExistingPivot($appointment->vaccine_id, [
                'available_quantity' => $vaccinePivot->pivot->available_quantity - 1
            ]);
        }

        $appointment->update([
            'status' => 'approved',
            'notes' => $request->input('notes') ?? 'Approved by hospital'
        ]);

        return redirect()->back()->with('success', 'Appointment approved successfully.');
    }

    public function reject(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        
        // Check if user is hospital
        if ($user->role !== 'hospital') {
            abort(403, 'Unauthorized action.');
        }
        
        // Get hospital associated with user
        $hospital = $user->hospital;
        
        if (!$hospital || $appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment is already rejected or completed
        if ($appointment->status === 'rejected') {
            return redirect()->back()->with('error', 'Appointment is already rejected.');
        }
        
        if ($appointment->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot reject a completed appointment.');
        }

        // If it was a vaccination appointment, restore vaccine quantity (if it was reserved)
        if ($appointment->type === 'vaccination' && $appointment->vaccine_id && $appointment->status === 'approved') {
            $vaccinePivot = $hospital->vaccines()
                ->where('vaccine_id', $appointment->vaccine_id)
                ->first();
            
            if ($vaccinePivot) {
                $hospital->vaccines()->updateExistingPivot($appointment->vaccine_id, [
                    'available_quantity' => $vaccinePivot->pivot->available_quantity + 1
                ]);
            }
        }

        $appointment->update([
            'status' => 'rejected',
            'notes' => $request->input('reason') ?? 'Rejected by hospital'
        ]);

        return redirect()->back()->with('success', 'Appointment rejected successfully.');
    }
    
    /**
     * Complete appointment (for hospital)
     */
    public function complete(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        
        // Check if user is hospital
        if ($user->role !== 'hospital') {
            abort(403, 'Unauthorized action.');
        }
        
        // Get hospital associated with user
        $hospital = $user->hospital;
        
        if (!$hospital || $appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment is approved
        if ($appointment->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved appointments can be marked as completed.');
        }

        $appointment->update([
            'status' => 'completed',
            'notes' => $request->input('notes') ?? 'Completed by hospital'
        ]);

        return redirect()->back()->with('success', 'Appointment marked as completed.');
    }
}