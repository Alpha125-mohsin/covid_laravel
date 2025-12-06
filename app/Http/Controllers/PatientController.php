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
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PatientController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        
        $stats = [
            'total_appointments' => Appointment::where('patient_id', $userId)->count(),
            'upcoming_appointments' => Appointment::where('patient_id', $userId)
                ->where('status', 'approved')
                ->where('appointment_date', '>=', today())
                ->count(),
            'tests_taken' => Appointment::where('patient_id', $userId)
                ->where('type', 'test')
                ->where('status', 'completed')
                ->count(),
            'vaccinations_taken' => Appointment::where('patient_id', $userId)
                ->where('type', 'vaccination')
                ->where('status', 'completed')
                ->count()
        ];

        $upcomingAppointments = Appointment::with(['hospital', 'vaccine'])
            ->where('patient_id', $userId)
            ->where('status', 'approved')
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        return view('patient.dashboard', compact('stats', 'upcomingAppointments'));
    }

    // Hospital Search
    public function searchHospitals(Request $request)
    {
        $query = Hospital::where('status', 'approved');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('hospital_name', 'like', "%$search%")
                  ->orWhere('city', 'like', "%$search%")
                  ->orWhere('state', 'like', "%$search%");
            });
        }

        if ($request->has('type') && $request->type === 'vaccination') {
            $query->whereHas('vaccines');
        }

        $hospitals = $query->paginate(10);

        return view('patient.hospitals.search', compact('hospitals'));
    }

    public function hospitalDetails($id)
    {
        $hospital = Hospital::with(['vaccines' => function($query) {
            $query->where('status', 'available')
                  ->where('available_doses', '>', 0);
        }])->findOrFail($id);

        $availableVaccines = $hospital->vaccines;

        return view('patient.hospitals.show', compact('hospital', 'availableVaccines'));
    }

    // Appointment Booking
    public function bookAppointment(Request $request, $hospitalId)
    {
        $request->validate([
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'reason' => 'nullable|string|max:500',
            'terms' => 'required|accepted'
        ]);

        if ($request->type === 'vaccination') {
            $request->validate([
                'vaccine_id' => 'required|exists:vaccines,id'
            ]);
        }

        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'hospital_id' => $hospitalId,
            'vaccine_id' => $request->vaccine_id ?? null,
            'type' => $request->type,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->route('patient.appointments')
            ->with('success', 'Appointment booked successfully. Waiting for hospital approval.');
    }

    // Appointment Management
    public function appointments()
    {
        $userId = Auth::id();
        $appointments = Appointment::with(['hospital', 'vaccine', 'testResult', 'vaccinationRecord'])
            ->where('patient_id', $userId)
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('patient.appointments.index', compact('appointments'));
    }

    public function cancelAppointment($id)
    {
        $userId = Auth::id();
        $appointment = Appointment::where('patient_id', $userId)->findOrFail($id);
        
        if ($appointment->status !== 'cancelled' && $appointment->status !== 'completed') {
            $appointment->status = 'cancelled';
            $appointment->save();
            return redirect()->back()->with('success', 'Appointment cancelled successfully.');
        }
        
        return redirect()->back()->with('error', 'Cannot cancel this appointment.');
    }

    // Test Results with Vaccination Suggestions
    public function testResults()
    {
        $userId = Auth::id();
        $results = TestResult::whereHas('appointment', function($query) use ($userId) {
            $query->where('patient_id', $userId);
        })->with(['appointment.hospital'])->get();

        return view('patient.results.test', compact('results'));
    }

    // Vaccination Records
    public function vaccinationRecords()
    {
        $userId = Auth::id();
        $records = VaccinationRecord::whereHas('appointment', function($query) use ($userId) {
            $query->where('patient_id', $userId);
        })->with(['appointment.hospital', 'appointment.vaccine'])->get();

        return view('patient.results.vaccination', compact('records'));
    }

    // Profile Management
    public function profile()
    {
        $user = Auth::user();
        return view('patient.profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'pincode' => 'nullable|string',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed'
        ]);

        $data = $request->only(['name', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'dob', 'gender']);

        // Update password if provided
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (Hash::check($request->current_password, $user->password)) {
                $data['password'] = Hash::make($request->new_password);
            } else {
                return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    // Delete Account
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'required|current_password',
        ]);

        // Logout user
        Auth::logout();

        // Delete user
        $user->delete();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }
}