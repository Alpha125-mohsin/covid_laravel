<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\Appointment;
use App\Models\TestResult;
use App\Models\VaccinationRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_hospitals' => Hospital::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_hospitals' => Hospital::where('status', 'pending')->count(),
        ];
        
        $recentAppointments = Appointment::with(['patient', 'hospital'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        $recentHospitals = Hospital::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentAppointments', 'recentHospitals'));
    }
    
    /**
     * Get Dashboard Stats (AJAX)
     */
    public function getDashboardStats()
    {
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_hospitals' => Hospital::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_hospitals' => Hospital::where('status', 'pending')->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Patient Management
     */
    public function patients()
    {
        $patients = User::where('role', 'patient')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.patients.index', compact('patients'));
    }
    
    public function patientDetails(User $patient)
    {
        $appointments = $patient->appointments()->with('hospital')->get();
        $testResults = $patient->testResults()->get();
        
        return view('admin.patients.show', compact('patient', 'appointments', 'testResults'));
    }
    
    public function patientEdit(User $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }
    
    public function patientUpdate(Request $request, User $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patient->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'status' => 'required|in:active,inactive,pending,suspended',
        ]);
        
        $patient->update($validated);
        
        return redirect()->route('admin.patients.show', $patient)
            ->with('success', 'Patient updated successfully.');
    }
    
    public function patientDestroy(User $patient)
    {
        $patient->delete();
        
        return redirect()->route('admin.patients')
            ->with('success', 'Patient deleted successfully.');
    }
    
    public function updatePatientStatus(Request $request, User $patient)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,pending,suspended',
        ]);
        
        $patient->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Patient status updated successfully.');
    }

    /**
     * Hospital Management
     */
    public function hospitals()
    {
        $hospitals = Hospital::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.hospitals.index', compact('hospitals'));
    }
    
    public function hospitalDetails(Hospital $hospital)
    {
        $appointments = $hospital->appointments()->with('patient')->get();
        $vaccines = $hospital->vaccines;
        
        return view('admin.hospitals.show', compact('hospital', 'appointments', 'vaccines'));
    }
    
    public function hospitalEdit(Hospital $hospital)
    {
        return view('admin.hospitals.edit', compact('hospital'));
    }
    
    public function updateHospital(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'status' => 'required|in:pending,approved,rejected',
        ]);
        
        $hospital->update($validated);
        
        return redirect()->route('admin.hospitals.show', $hospital)
            ->with('success', 'Hospital updated successfully.');
    }
    
    public function approveHospital(Request $request, Hospital $hospital)
    {
        $hospital->update(['status' => 'approved']);
        
        return redirect()->back()->with('success', 'Hospital approved successfully.');
    }
    
    public function rejectHospital(Request $request, Hospital $hospital)
    {
        $hospital->update(['status' => 'rejected']);
        
        return redirect()->back()->with('success', 'Hospital rejected.');
    }
    
    public function updateHospitalStatus(Request $request, Hospital $hospital)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        
        $hospital->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Hospital status updated successfully.');
    }

    /**
     * Vaccine Management
     */
    public function vaccines()
    {
        $vaccines = Vaccine::orderBy('name')->paginate(20);
        return view('admin.vaccines.index', compact('vaccines'));
    }
    
    public function createVaccine()
    {
        return view('admin.vaccines.create');
    }
    
    public function storeVaccine(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'doses_required' => 'required|integer|min:1|max:3',
            'interval_days' => 'nullable|integer|min:1',
            'total_doses' => 'required|integer|min:0',
            'available_doses' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);
        
        Vaccine::create($validated);
        
        return redirect()->route('admin.vaccines')
            ->with('success', 'Vaccine added successfully.');
    }
    
    public function editVaccine(Vaccine $vaccine)
    {
        return view('admin.vaccines.edit', compact('vaccine'));
    }
    
    public function updateVaccine(Request $request, Vaccine $vaccine)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'doses_required' => 'required|integer|min:1|max:3',
            'interval_days' => 'nullable|integer|min:1',
            'total_doses' => 'required|integer|min:0',
            'available_doses' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);
        
        $vaccine->update($validated);
        
        return redirect()->route('admin.vaccines')
            ->with('success', 'Vaccine updated successfully.');
    }
    
    public function destroyVaccine(Vaccine $vaccine)
    {
        $vaccine->delete();
        
        return redirect()->route('admin.vaccines')
            ->with('success', 'Vaccine deleted successfully.');
    }
    
    public function updateVaccineStatus(Request $request, Vaccine $vaccine)
    {
        $request->validate([
            'status' => 'required|in:available,unavailable',
        ]);
        
        $vaccine->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Vaccine status updated successfully.');
    }

    /**
     * Appointments Management (Bookings)
     */
    public function appointments()
    {
        $appointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);
            
        return view('admin.appointments.index', compact('appointments'));
    }
    
    public function bookings()
    {
        // Alias for appointments
        return $this->appointments();
    }
    
    public function pendingAppointments()
    {
        $appointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(20);
            
        return view('admin.appointments.pending', compact('appointments'));
    }
    
    public function approvedAppointments()
    {
        $appointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'approved')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(20);
            
        return view('admin.appointments.approved', compact('appointments'));
    }
    
    public function rejectedAppointments()
    {
        $appointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'rejected')
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);
            
        return view('admin.appointments.rejected', compact('appointments'));
    }
    
    public function appointmentDetails(Appointment $appointment)
    {
        $appointment->load(['patient', 'hospital', 'vaccine', 'testResult', 'vaccinationRecord']);
        
        return view('admin.appointments.show', compact('appointment'));
    }
    
    public function approveAppointment(Request $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => 'approved',
            'notes' => $request->input('notes') ?? 'Approved by admin'
        ]);
        
        return redirect()->back()->with('success', 'Appointment approved successfully.');
    }
    
    public function rejectAppointment(Request $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => 'rejected',
            'notes' => $request->input('reason') ?? 'Rejected by admin'
        ]);
        
        return redirect()->back()->with('success', 'Appointment rejected successfully.');
    }

    /**
     * Reports
     */
    public function reports()
    {
        return view('admin.reports.index');
    }
    
    public function testResultsReport(Request $request)
    {
        $query = TestResult::with(['patient', 'appointment']);
        
        if ($request->has('date_from')) {
            $query->whereDate('test_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('test_date', '<=', $request->date_to);
        }
        
        if ($request->has('result')) {
            $query->where('result', $request->result);
        }
        
        $testResults = $query->orderBy('test_date', 'desc')->paginate(20);
        
        return view('admin.reports.test-results', compact('testResults'));
    }
    
    public function vaccinationReport(Request $request)
    {
        $query = VaccinationRecord::with(['appointment.patient', 'appointment.vaccine']);
        
        if ($request->has('date_from')) {
            $query->whereDate('vaccination_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('vaccination_date', '<=', $request->date_to);
        }
        
        if ($request->has('vaccine_id')) {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->where('vaccine_id', $request->vaccine_id);
            });
        }
        
        $vaccinations = $query->orderBy('vaccination_date', 'desc')->paginate(20);
        
        return view('admin.reports.vaccination', compact('vaccinations'));
    }
    
    public function exportTestResults(Request $request)
    {
        // Implement export logic (CSV/Excel)
        return response()->json(['message' => 'Export feature not implemented yet']);
    }
    
    public function exportVaccination(Request $request)
    {
        // Implement export logic (CSV/Excel)
        return response()->json(['message' => 'Export feature not implemented yet']);
    }
    
    public function generateReport(Request $request)
    {
        $type = $request->input('report_type');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        
        // Implement report generation logic
        return redirect()->back()->with('info', 'Report generation feature coming soon.');
    }

    /**
     * Admin Profile
     */
    public function profile()
    {
        return view('admin.profile.index');
    }
    
    public function editProfile()
    {
        return view('admin.profile.edit');
    }
    
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
        ]);
        
        User::where('id', $user->id)->update($validated);
        
        return redirect()->route('admin.profile')
            ->with('success', 'Profile updated successfully.');
    }
}