    <?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Hospital;
use App\Models\Vaccine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function create(Hospital $hospital)
    {
        // Check if hospital is approved
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved for appointments.');
        }

        $availableVaccines = $hospital->availableVaccines()->get();
        
        return view('patient.appointments.create', compact('hospital', 'availableVaccines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'vaccine_id' => 'nullable|exists:vaccines,id',
            'appointment_type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'nullable|string|max:500',
        ]);

        // Check if user is patient
        if (!Auth::user()->isPatient()) {
            return redirect()->back()->with('error', 'Only patients can book appointments.');
        }

        // Check hospital status
        $hospital = Hospital::findOrFail($validated['hospital_id']);
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved.');
        }

        // For vaccination appointments, check vaccine availability
        if ($validated['appointment_type'] === 'vaccination' && isset($validated['vaccine_id'])) {
            $vaccine = Vaccine::findOrFail($validated['vaccine_id']);
            
            // Check if hospital has this vaccine
            $hospitalVaccine = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first();
            
            if (!$hospitalVaccine || $hospitalVaccine->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Selected vaccine is not available at this hospital.');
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
                'vaccine_id' => $validated['appointment_type'] === 'vaccination' ? $validated['vaccine_id'] : null,
                'appointment_type' => $validated['appointment_type'],
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'reason' => $validated['reason'] ?? null,
                'status' => 'pending',
            ]);

            return redirect()->route('patient.appointments.show', $appointment)
                ->with('success', 'Appointment booked successfully! It will be approved by the hospital.');
                
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to book appointment. Please try again.');
        }
    }

    public function show(Appointment $appointment)
    {
        // Check authorization
        $user = Auth::user();
        
        if ($user->isPatient() && $appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }
        
        if ($user->isHospital() && $appointment->hospital_id !== $user->hospital->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        // Check authorization
        if (Auth::id() !== $appointment->patient_id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment can be cancelled
        if (!$appointment->canBeCancelled()) {
            return redirect()->back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update([
            'status' => 'cancelled',
            'notes' => $request->input('reason') ?? 'Cancelled by user'
        ]);

        // If it was a vaccination appointment, restore vaccine quantity
        if ($appointment->appointment_type === 'vaccination' && $appointment->vaccine_id) {
            $hospital = $appointment->hospital;
            $vaccine = $appointment->vaccine;
            
            $pivot = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first()->pivot;
            $pivot->available_quantity += 1;
            $pivot->save();
        }

        return redirect()->back()->with('success', 'Appointment cancelled successfully.');
    }

    public function approve(Request $request, Appointment $appointment)
    {
        // Only hospital can approve their own appointments
        $hospital = Auth::user()->hospital;
        
        if (!$hospital || $appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }

        // For vaccination appointments, check and reserve vaccine
        if ($appointment->appointment_type === 'vaccination' && $appointment->vaccine_id) {
            $vaccinePivot = $hospital->vaccines()->where('vaccine_id', $appointment->vaccine_id)->first();
            
            if (!$vaccinePivot || $vaccinePivot->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Vaccine not available. Cannot approve appointment.');
            }

            // Reserve vaccine
            $vaccinePivot->pivot->available_quantity -= 1;
            $vaccinePivot->pivot->save();
        }

        $appointment->update([
            'status' => 'approved',
            'notes' => $request->input('notes') ?? 'Approved by hospital'
        ]);

        return redirect()->back()->with('success', 'Appointment approved successfully.');
    }

    public function reject(Request $request, Appointment $appointment)
    {
        // Only hospital can reject their own appointments
        $hospital = Auth::user()->hospital;
        
        if (!$hospital || $appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->update([
            'status' => 'rejected',
            'notes' => $request->input('reason') ?? 'Rejected by hospital'
        ]);

        return redirect()->back()->with('success', 'Appointment rejected successfully.');
    }
}