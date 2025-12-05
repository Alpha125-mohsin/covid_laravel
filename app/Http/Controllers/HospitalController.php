<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\Appointment;
use App\Models\TestResult;
use App\Models\VaccinationRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    public function dashboard()
    {
        $hospital = Auth::user()->hospital;
        
        $stats = [
            'total_appointments' => Appointment::where('hospital_id', $hospital->id)->count(),
            'today_appointments' => Appointment::where('hospital_id', $hospital->id)
                ->whereDate('appointment_date', today())
                ->count(),
            'pending_requests' => Appointment::where('hospital_id', $hospital->id)
                ->where('status', 'pending')
                ->count(),
            'available_vaccines' => $hospital->vaccines()->sum('pivot.quantity')
        ];

        $recentAppointments = Appointment::with(['patient', 'vaccine'])
            ->where('hospital_id', $hospital->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('hospital.dashboard', compact('stats', 'recentAppointments'));
    }

    // Patient Management
    public function patients()
    {
        $hospital = Auth::user()->hospital;
        
        $patients = User::where('role', 'patient')
            ->whereHas('appointments', function($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })
            ->paginate(10);

        return view('hospital.patients.index', compact('patients'));
    }

    // Appointment Management
    public function appointments()
    {
        $hospital = Auth::user()->hospital;
        
        $appointments = Appointment::with(['patient', 'vaccine'])
            ->where('hospital_id', $hospital->id)
            ->orderBy('appointment_date', 'desc')
            ->paginate(15);

        return view('hospital.appointments.index', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        
        if ($request->status === 'approved' && $appointment->type === 'vaccination') {
            $vaccine = $appointment->vaccine;
            if ($vaccine && $vaccine->available_doses > 0) {
                $vaccine->available_doses -= 1;
                $vaccine->save();
            }
        }
        
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }

    // Test Results
    public function testResults()
    {
        $hospital = Auth::user()->hospital;
        
        $appointments = Appointment::with(['patient', 'testResult'])
            ->where('hospital_id', $hospital->id)
            ->where('type', 'test')
            ->where('status', 'approved')
            ->paginate(10);

        return view('hospital.test-results.index', compact('appointments'));
    }

    public function createTestResult($appointmentId)
    {
        $appointment = Appointment::with('patient')->findOrFail($appointmentId);
        return view('hospital.test-results.create', compact('appointment'));
    }

    public function storeTestResult(Request $request, $appointmentId)
    {
        $request->validate([
            'result' => 'required|in:positive,negative,inconclusive',
            'test_date' => 'required|date',
            'tested_by' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $testResult = TestResult::create([
            'appointment_id' => $appointmentId,
            'result' => $request->result,
            'test_date' => $request->test_date,
            'tested_by' => $request->tested_by,
            'notes' => $request->notes
        ]);

        $appointment = Appointment::find($appointmentId);
        $appointment->status = 'completed';
        $appointment->save();

        return redirect()->route('hospital.test-results')->with('success', 'Test result saved successfully.');
    }

    // Vaccination Management
    public function vaccinations()
    {
        $hospital = Auth::user()->hospital;
        
        $appointments = Appointment::with(['patient', 'vaccine', 'vaccinationRecord'])
            ->where('hospital_id', $hospital->id)
            ->where('type', 'vaccination')
            ->where('status', 'approved')
            ->paginate(10);

        return view('hospital.vaccinations.index', compact('appointments'));
    }

    public function createVaccinationRecord($appointmentId)
    {
        $appointment = Appointment::with(['patient', 'vaccine'])->findOrFail($appointmentId);
        return view('hospital.vaccinations.create', compact('appointment'));
    }

    public function storeVaccinationRecord(Request $request, $appointmentId)
    {
        $request->validate([
            'dose_number' => 'required|integer|min:1',
            'vaccination_date' => 'required|date',
            'batch_number' => 'required|string|max:255',
            'administered_by' => 'required|string|max:255',
            'side_effects' => 'nullable|string'
        ]);

        VaccinationRecord::create([
            'appointment_id' => $appointmentId,
            'dose_number' => $request->dose_number,
            'vaccination_date' => $request->vaccination_date,
            'batch_number' => $request->batch_number,
            'administered_by' => $request->administered_by,
            'side_effects' => $request->side_effects
        ]);

        $appointment = Appointment::find($appointmentId);
        $appointment->status = 'completed';
        $appointment->save();

        return redirect()->route('hospital.vaccinations')->with('success', 'Vaccination recorded successfully.');
    }

    // Vaccine Inventory
    public function vaccines()
    {
        $hospital = Auth::user()->hospital;
        $vaccines = Vaccine::where('status', 'available')->get();
        $hospitalVaccines = $hospital->vaccines()->withPivot('quantity')->get();

        return view('hospital.vaccines.index', compact('vaccines', 'hospitalVaccines'));
    }

    public function updateVaccineInventory(Request $request)
    {
        $hospital = Auth::user()->hospital;
        $hospital->vaccines()->sync($request->vaccines);

        return redirect()->back()->with('success', 'Vaccine inventory updated successfully.');
    }
}