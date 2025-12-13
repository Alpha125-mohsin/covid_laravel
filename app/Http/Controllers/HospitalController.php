<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\Vaccine;
use App\Models\TestResult;
use App\Models\VaccinationRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class HospitalController extends Controller
{
     public function show($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('patient.hospitals.show', compact('hospital'));
    }
    // ============ DASHBOARD ============
    public function dashboard()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->first();
        
        if (!$hospital) {
            return redirect()->route('hospital.profile.create')->with('error', 'Please complete your hospital profile first.');
        }
        
        $stats = [
            'total_appointments' => $hospital->appointments()->count(),
            'pending_appointments' => $hospital->appointments()->where('status', 'pending')->count(),
            'approved_appointments' => $hospital->appointments()->where('status', 'approved')->count(),
            'today_appointments' => $hospital->appointments()
                ->whereDate('appointment_date', today())
                ->where('status', 'approved')
                ->count(),
            'total_patients' => User::where('role', 'patient')
                ->whereHas('appointments', function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id);
                })
                ->distinct()
                ->count(),
            'completed_tests' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->count(),
            'completed_vaccinations' => VaccinationRecord::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->count(),
        ];
        
        $todayAppointments = $hospital->appointments()
            ->whereDate('appointment_date', today())
            ->where('status', 'approved')
            ->with('patient')
            ->orderBy('appointment_time')
            ->get();
        
        $pendingAppointments = $hospital->appointments()
            ->where('status', 'pending')
            ->with('patient')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        $recentTests = TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })
            ->with(['patient', 'appointment'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('hospital.dashboard', compact('stats', 'todayAppointments', 'pendingAppointments', 'recentTests', 'hospital'));
    }
    
    // ============ PROFILE MANAGEMENT ============
    public function profile()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->first();
        
        if (!$hospital) {
            return redirect()->route('hospital.profile.create');
        }
        
        return view('hospital.profile.index', compact('hospital'));
    }
    
    public function createProfile()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->first();
        
        if ($hospital) {
            return redirect()->route('hospital.profile');
        }
        
        return view('hospital.profile.create');
    }
    
    public function storeProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'license_number' => 'required|string|max:100|unique:hospitals,license_number',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'registration_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);
        
        $hospitalData = [
            'user_id' => $user->id,
            'hospital_name' => $validated['hospital_name'],
            'license_number' => $validated['license_number'],
            'contact_person' => $validated['contact_person'],
            'contact_phone' => $validated['contact_phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => 'pending',
        ];
        
        if ($request->hasFile('registration_certificate')) {
            $path = $request->file('registration_certificate')->store('hospital_documents', 'public');
            $hospitalData['registration_certificate_path'] = $path;
        }
        
        Hospital::create($hospitalData);
        
        return redirect()->route('hospital.dashboard')->with('success', 'Hospital profile submitted for approval.');
    }
    
    public function editProfile()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        return view('hospital.profile.edit', compact('hospital'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'registration_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);
        
        $hospital->update([
            'hospital_name' => $validated['hospital_name'],
            'contact_person' => $validated['contact_person'],
            'contact_phone' => $validated['contact_phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);
        
        if ($request->hasFile('registration_certificate')) {
            if ($hospital->registration_certificate_path) {
                Storage::disk('public')->delete($hospital->registration_certificate_path);
            }
            
            $path = $request->file('registration_certificate')->store('hospital_documents', 'public');
            $hospital->update(['registration_certificate_path' => $path]);
        }
        
        return redirect()->route('hospital.profile')->with('success', 'Profile updated successfully.');
    }
    
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
        
        $user->update(['password' => Hash::make($request->new_password)]);
        
        return back()->with('success', 'Password changed successfully.');
    }
    
    // ============ PATIENT MANAGEMENT ============
    public function patients(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = User::where('role', 'patient')
            ->whereHas('appointments', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })
            ->with(['appointments' => function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            }])
            ->withCount([
                'appointments as total_appointments' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id);
                },
                'appointments as pending_appointments' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id)
                        ->where('status', 'pending');
                },
                'appointments as approved_appointments' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id)
                        ->where('status', 'approved');
                }
            ]);
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('status')) {
            $status = $request->status;
            if ($status === 'has_appointments') {
                $query->whereHas('appointments', function ($q) use ($hospital) {
                    $q->where('hospital_id', $hospital->id);
                });
            }
        }
        
        $patients = $query->orderBy('name')->paginate(20);
        
        return view('hospital.patients.index', compact('patients', 'hospital'));
    }
    
    public function patientDetails(User $patient)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $hasAppointments = $patient->appointments()
            ->where('hospital_id', $hospital->id)
            ->exists();
        
        if (!$hasAppointments) {
            abort(403, 'This patient does not have appointments with your hospital.');
        }
        
        $appointments = $patient->appointments()
            ->where('hospital_id', $hospital->id)
            ->with('vaccine')
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(10);
        
        $testResults = TestResult::where('patient_id', $patient->id)
            ->whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })
            ->with('appointment')
            ->orderBy('test_date', 'desc')
            ->get();
        
        $vaccinationRecords = VaccinationRecord::whereHas('appointment', function ($query) use ($hospital, $patient) {
            $query->where('hospital_id', $hospital->id)
                ->where('patient_id', $patient->id);
        })
        ->with('appointment.vaccine')
        ->orderBy('vaccination_date', 'desc')
        ->get();
        
        $stats = [
            'total_appointments' => $patient->appointments()->where('hospital_id', $hospital->id)->count(),
            'test_appointments' => $patient->appointments()->where('hospital_id', $hospital->id)->where('type', 'test')->count(),
            'vaccination_appointments' => $patient->appointments()->where('hospital_id', $hospital->id)->where('type', 'vaccination')->count(),
            'completed_tests' => $testResults->count(),
            'completed_vaccinations' => $vaccinationRecords->count(),
        ];
        
        return view('hospital.patients.show', compact('patient', 'appointments', 'testResults', 'vaccinationRecords', 'stats', 'hospital'));
    }
    
    // ============ APPOINTMENT MANAGEMENT ============
    public function appointments(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = $hospital->appointments()
            ->with(['patient', 'vaccine']);
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);
        
        return view('hospital.appointments.index', compact('appointments', 'hospital'));
    }
    
    public function appointmentDetails(Appointment $appointment)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $appointment->load(['patient', 'vaccine', 'testResult', 'vaccinationRecord']);
        
        return view('hospital.appointments.show', compact('appointment', 'hospital'));
    }
    
    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed,cancelled',
            'reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        $appointment->update([
            'status' => $request->status,
            'reason' => $request->reason,
            'notes' => $request->notes,
        ]);
        
        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }
    
    public function sendRequestToPatient(Request $request, User $patient)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $request->validate([
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'hospital_id' => $hospital->id,
            'type' => $request->type,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',
            'reason' => 'Request sent by hospital',
            'notes' => $request->notes,
            'requested_by_hospital' => true,
        ]);
        
        return redirect()->back()->with('success', 'Appointment request sent to patient successfully.');
    }
    
    // ============ COVID TEST MANAGEMENT ============
    public function testResults(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        // Get approved test appointments without results
        $pendingTestAppointments = Appointment::where('hospital_id', $hospital->id)
            ->where('type', 'test')
            ->where('status', 'approved')
            ->whereDoesntHave('testResult')
            ->with('patient')
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();
        
        // Get completed test results
        $query = TestResult::whereHas('appointment', function ($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id);
        })
        ->with(['patient', 'appointment'])
        ->orderBy('test_date', 'desc');
        
        if ($request->has('result') && $request->result) {
            $query->where('result', $request->result);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('test_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('test_date', '<=', $request->date_to);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $testResults = $query->paginate(20);
        
        $stats = [
            'total' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->count(),
            'pending' => $pendingTestAppointments->count(),
            'positive' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'positive')->count(),
            'negative' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'negative')->count(),
            'inconclusive' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'inconclusive')->count(),
        ];
        
        return view('hospital.test-results.index', compact('testResults', 'pendingTestAppointments', 'stats', 'hospital'));
    }
    
    public function createTestResult(Appointment $appointment)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        if ($appointment->type !== 'test') {
            return redirect()->back()->with('error', 'This appointment is not for COVID test.');
        }
        
        if ($appointment->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved appointments can have test results.');
        }
        
        $existingResult = TestResult::where('appointment_id', $appointment->id)->first();
        if ($existingResult) {
            return redirect()->route('hospital.test-results.edit', $existingResult);
        }
        
        return view('hospital.test-results.create', compact('appointment', 'hospital'));
    }
    
    public function storeTestResult(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'result' => 'required|in:positive,negative,inconclusive',
            'test_date' => 'required|date',
            'tested_by' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'certificate' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);
        
        $certificatePath = null;
        if ($request->hasFile('certificate')) {
            $certificatePath = $request->file('certificate')->store('test_certificates', 'public');
        }
        
        TestResult::create([
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'result' => $validated['result'],
            'test_date' => $validated['test_date'],
            'tested_by' => $validated['tested_by'],
            'notes' => $validated['notes'],
            'certificate_path' => $certificatePath,
        ]);
        
        $appointment->update(['status' => 'completed']);
        
        return redirect()->route('hospital.test-results')->with('success', 'Test result recorded successfully.');
    }
    
    public function editTestResult(TestResult $testResult)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($testResult->appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('hospital.test-results.edit', compact('testResult', 'hospital'));
    }
    
    public function updateTestResult(Request $request, TestResult $testResult)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($testResult->appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'result' => 'required|in:positive,negative,inconclusive',
            'test_date' => 'required|date',
            'tested_by' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'certificate' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);
        
        $updateData = [
            'result' => $validated['result'],
            'test_date' => $validated['test_date'],
            'tested_by' => $validated['tested_by'],
            'notes' => $validated['notes'],
        ];
        
        if ($request->hasFile('certificate')) {
            if ($testResult->certificate_path) {
                Storage::disk('public')->delete($testResult->certificate_path);
            }
            
            $certificatePath = $request->file('certificate')->store('test_certificates', 'public');
            $updateData['certificate_path'] = $certificatePath;
        }
        
        $testResult->update($updateData);
        
        return redirect()->route('hospital.test-results')->with('success', 'Test result updated successfully.');
    }
    
    public function downloadTestCertificate(TestResult $testResult)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($testResult->appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        if (!$testResult->certificate_path) {
            return redirect()->back()->with('error', 'No certificate available.');
        }
        
        return response()->download(storage_path('app/public/' . $testResult->certificate_path));
    }
    
    public function generateTestReport(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = TestResult::whereHas('appointment', function ($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id);
        })
        ->with(['patient', 'appointment'])
        ->orderBy('test_date', 'desc');
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('test_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('test_date', '<=', $request->date_to);
        }
        
        if ($request->has('result') && $request->result) {
            $query->where('result', $request->result);
        }
        
        $testResults = $query->get();
        
        $data = [
            'hospital' => $hospital,
            'testResults' => $testResults,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
            'generated_at' => now(),
        ];
        
        $pdf = PDF::loadView('hospital.reports.test-report', $data);
        
        return $pdf->download('covid-test-report-' . date('Y-m-d') . '.pdf');
    }
    
    // ============ VACCINATION MANAGEMENT ============
    // ============ VACCINATION MANAGEMENT ============
// ============ VACCINATION MANAGEMENT ============
public function vaccinations(Request $request)
{
    $user = Auth::user();
    $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
    
    // Get ALL vaccination appointments for this hospital
    $allVaccinationAppointments = Appointment::where('hospital_id', $hospital->id)
        ->where('type', 'vaccination')
        ->with(['patient', 'vaccine', 'vaccinationRecord'])
        ->orderBy('appointment_date', 'desc')
        ->orderBy('appointment_time', 'desc')
        ->get();
    
    // Separate into pending and completed
    $pendingVaccinationAppointments = $allVaccinationAppointments
        ->filter(function($appointment) {
            return $appointment->status == 'approved' && !$appointment->vaccinationRecord;
        });
    
    $completedVaccinationRecords = $allVaccinationAppointments
        ->filter(function($appointment) {
            return $appointment->vaccinationRecord;
        })
        ->map(function($appointment) {
            return $appointment->vaccinationRecord;
        });
    
    // For pagination of completed records
    $query = VaccinationRecord::whereHas('appointment', function ($query) use ($hospital) {
        $query->where('hospital_id', $hospital->id);
    })
    ->with(['appointment.patient', 'appointment.vaccine'])
    ->orderBy('vaccination_date', 'desc');
    
    // Apply filters if any
    if ($request->has('vaccine_name') && $request->vaccine_name) {
        $query->where('vaccine_name', 'like', "%{$request->vaccine_name}%");
    }
    
    if ($request->has('date_from') && $request->date_from) {
        $query->whereDate('vaccination_date', '>=', $request->date_from);
    }
    
    if ($request->has('date_to') && $request->date_to) {
        $query->whereDate('vaccination_date', '<=', $request->date_to);
    }
    
    if ($request->has('search')) {
        $search = $request->search;
        $query->whereHas('appointment.patient', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }
    
    $vaccinationRecords = $query->paginate(20);
    
    // Calculate statistics
    $stats = [
        'pending_vaccinations' => $pendingVaccinationAppointments->count(),
        'completed_vaccinations' => $completedVaccinationRecords->count(),
        'first_dose' => $completedVaccinationRecords->where('dose_number', 1)->count(),
        'second_dose' => $completedVaccinationRecords->where('dose_number', 2)->count(),
        'booster' => $completedVaccinationRecords->where('dose_number', '>', 2)->count(),
    ];
    
    return view('hospital.vaccinations.index', compact(
        'allVaccinationAppointments',
        'pendingVaccinationAppointments', 
        'vaccinationRecords', 
        'stats', 
        'hospital'
    ));
}
    
    public function updateVaccination(Request $request, Appointment $appointment)
{
    $user = Auth::user();
    $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
    
    if ($appointment->hospital_id !== $hospital->id) {
        abort(403, 'Unauthorized action.');
    }
    
    if ($appointment->type !== 'vaccination') {
        return redirect()->back()->with('error', 'This appointment is not for vaccination.');
    }
    
    $request->validate([
        'vaccine_name' => 'required|string|max:255',
        'dose_number' => 'required|integer|min:1',
        'batch_number' => 'required|string|max:100',
        'vaccination_date' => 'required|date',
        'administered_by' => 'required|string|max:255',
        'notes' => 'nullable|string|max:1000',
    ]);
    
    // Check if vaccination record already exists
    $existingRecord = VaccinationRecord::where('appointment_id', $appointment->id)->first();
    
    if ($existingRecord) {
        // Update existing record
        $existingRecord->update([
            'vaccine_name' => $request->vaccine_name,
            'dose_number' => $request->dose_number,
            'batch_number' => $request->batch_number,
            'vaccination_date' => $request->vaccination_date,
            'administered_by' => $request->administered_by,
            'notes' => $request->notes,
        ]);
    } else {
        // Create new record
        VaccinationRecord::create([
            'appointment_id' => $appointment->id,
            'vaccine_name' => $request->vaccine_name,
            'dose_number' => $request->dose_number,
            'batch_number' => $request->batch_number,
            'vaccination_date' => $request->vaccination_date,
            'administered_by' => $request->administered_by,
            'notes' => $request->notes,
        ]);
        
        // Update appointment status to completed
        $appointment->update(['status' => 'completed']);
    }
    
    // Update vaccine inventory if vaccine is in hospital inventory
    if ($appointment->vaccine_id) {
        $vaccinePivot = $hospital->vaccines()->where('vaccine_id', $appointment->vaccine_id)->first();
        if ($vaccinePivot && $vaccinePivot->pivot->available_quantity > 0) {
            $hospital->vaccines()->updateExistingPivot($appointment->vaccine_id, [
                'available_quantity' => $vaccinePivot->pivot->available_quantity - 1
            ]);
        }
    }
    
    return redirect()->route('hospital.vaccinations')->with('success', 'Vaccination status updated successfully.');
}

/**
 * Store a newly created vaccination record in storage.
 */
public function storeVaccinationRecord(Request $request, Appointment $appointment)
{
    try {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        // Validate authorization
        if ($appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validate appointment type
        if ($appointment->type !== 'vaccination') {
            return redirect()->back()->with('error', 'This appointment is not for vaccination.');
        }
        
        // Validate appointment status
        if ($appointment->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved appointments can be vaccinated.');
        }
        
        // Validate form data
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'dose_number' => 'required|integer|min:1',
            'batch_number' => 'required|string|max:100',
            'vaccination_date' => 'required|date|before_or_equal:today',
            'administered_by' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        \Log::info('Creating vaccination record for appointment:', [
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'data' => $validated
        ]);
        
        // Check if vaccination record already exists
        $existingRecord = VaccinationRecord::where('appointment_id', $appointment->id)->first();
        
        if ($existingRecord) {
            return redirect()->back()->with('error', 'Vaccination record already exists for this appointment.');
        }
        
        // Create vaccination record
        $vaccinationRecord = VaccinationRecord::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'vaccine_name' => $validated['vaccine_name'],
            'dose_number' => $validated['dose_number'],
            'batch_number' => $validated['batch_number'],
            'vaccination_date' => $validated['vaccination_date'],
            'administered_by' => $validated['administered_by'],
            'notes' => $validated['notes'],
        ]);
        
        \Log::info('Vaccination record created:', ['record_id' => $vaccinationRecord->id]);
        
        // Update appointment status to completed
        $appointment->update([
            'status' => 'completed',
            'notes' => 'Vaccination administered on ' . $validated['vaccination_date']
        ]);
        
        \Log::info('Appointment status updated to completed:', ['appointment_id' => $appointment->id]);
        
        // Update vaccine inventory if vaccine is in hospital inventory
        if ($appointment->vaccine_id) {
            $vaccinePivot = $hospital->vaccines()
                ->where('vaccine_id', $appointment->vaccine_id)
                ->first();
                
            if ($vaccinePivot && $vaccinePivot->pivot->available_quantity > 0) {
                $newQuantity = $vaccinePivot->pivot->available_quantity - 1;
                $hospital->vaccines()->updateExistingPivot($appointment->vaccine_id, [
                    'available_quantity' => $newQuantity
                ]);
                
                \Log::info('Vaccine inventory updated:', [
                    'vaccine_id' => $appointment->vaccine_id,
                    'old_quantity' => $vaccinePivot->pivot->available_quantity,
                    'new_quantity' => $newQuantity
                ]);
            }
        }
        
        return redirect()->route('hospital.vaccinations')
            ->with('success', 'Vaccination recorded successfully!');
            
    } catch (\Exception $e) {
        \Log::error('Error creating vaccination record: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to record vaccination: ' . $e->getMessage());
    }
}
public function updateVaccinationRecord(Request $request, VaccinationRecord $vaccinationRecord)
{
    $user = Auth::user();
    $hospital = Hospital::where('user_id', $user->id)->firstOrFail();

    if ($vaccinationRecord->appointment->hospital_id !== $hospital->id) {
        abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
        'vaccine_name' => 'required|string|max:255',
        'dose_number' => 'required|integer|min:1',
        'batch_number' => 'required|string|max:100',
        'vaccination_date' => 'required|date',
        'administered_by' => 'required|string|max:255',
        'notes' => 'nullable|string|max:1000',
    ]);

    $vaccinationRecord->update($validated);

    return redirect()->route('hospital.vaccinations')->with('success', 'Vaccination record updated successfully.');
}


/**
 * Show edit vaccination record form
 */
public function editVaccinationRecord(VaccinationRecord $vaccinationRecord)
{
    $user = Auth::user();
    $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
    
    // Check if the vaccination record belongs to this hospital
    if ($vaccinationRecord->appointment->hospital_id !== $hospital->id) {
        abort(403, 'Unauthorized action.');
    }
    
    // Load appointment and patient data
    $vaccinationRecord->load(['appointment', 'appointment.patient']);
    
    return view('hospital.vaccinations.edit', compact('vaccinationRecord', 'hospital'));
}
 public function approveAppointment(Request $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => 'approved',
            'notes' => $request->input('notes') ?? 'Approved by admin'
        ]);
        
        return redirect()->back()->with('success', 'Appointment approved successfully.');
    }
// ============ AUTO-GENERATE VACCINATION DATA ============
public function autoGenerateVaccinationData()
{
    $user = Auth::user();
    $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
    
    // Check if we already have data
    $existingVaccinationAppointments = Appointment::where('hospital_id', $hospital->id)
        ->where('type', 'vaccination')
        ->count();
    
    if ($existingVaccinationAppointments > 0) {
        return redirect()->route('hospital.vaccinations')
            ->with('info', 'Vaccination data already exists.');
    }
    
    // Get or create a patient
    $patient = User::where('role', 'patient')->first();
    if (!$patient) {
        $patient = User::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'patient',
            'phone' => '03001234567',
            'address' => '123 Main Street',
            'city' => 'Lahore',
            'state' => 'Punjab',
            'pincode' => '54000',
        ]);
    }
    
    // Create sample vaccines if not exist
    $vaccines = [
        ['name' => 'Pfizer-BioNTech', 'manufacturer' => 'Pfizer, Inc.'],
        ['name' => 'Moderna', 'manufacturer' => 'ModernaTX, Inc.'],
        ['name' => 'Johnson & Johnson', 'manufacturer' => 'Janssen'],
        ['name' => 'Covishield', 'manufacturer' => 'Serum Institute'],
        ['name' => 'Sinopharm', 'manufacturer' => 'Beijing Institute'],
    ];
    
    foreach ($vaccines as $vaccineData) {
        Vaccine::firstOrCreate(
            ['name' => $vaccineData['name']],
            ['manufacturer' => $vaccineData['manufacturer']]
        );
    }
    
    // Sample vaccine data for demo
    $vaccineData = [
        [
            'type' => 'vaccination',
            'status' => 'approved',
            'has_record' => false,
            'vaccine_name' => 'Pfizer-BioNTech',
            'dose_number' => 1,
            'date_offset' => 2, // 2 days from now
        ],
        [
            'type' => 'vaccination',
            'status' => 'completed',
            'has_record' => true,
            'vaccine_name' => 'Moderna',
            'dose_number' => 2,
            'date_offset' => -5, // 5 days ago
        ],
        [
            'type' => 'vaccination',
            'status' => 'completed',
            'has_record' => true,
            'vaccine_name' => 'Covishield',
            'dose_number' => 1,
            'date_offset' => -10, // 10 days ago
        ],
        [
            'type' => 'vaccination',
            'status' => 'approved',
            'has_record' => false,
            'vaccine_name' => 'Sinopharm',
            'dose_number' => 1,
            'date_offset' => 3, // 3 days from now
        ],
    ];
    
    foreach ($vaccineData as $data) {
        // Create appointment
        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'hospital_id' => $hospital->id,
            'type' => $data['type'],
            'appointment_date' => now()->addDays($data['date_offset'])->format('Y-m-d'),
            'appointment_time' => rand(9, 16) . ':00',
            'status' => $data['status'],
            'reason' => 'Routine vaccination',
        ]);
        
        // Create vaccination record if needed
        if ($data['has_record']) {
            VaccinationRecord::create([
                'appointment_id' => $appointment->id,
                'vaccine_name' => $data['vaccine_name'],
                'dose_number' => $data['dose_number'],
                'batch_number' => 'BATCH-' . rand(1000, 9999),
                'vaccination_date' => now()->addDays($data['date_offset'])->format('Y-m-d'),
                'administered_by' => 'Dr. ' . ['Ahmed', 'Khan', 'Smith', 'Johnson'][rand(0, 3)],
                'notes' => 'Vaccination administered successfully. No side effects reported.',
            ]);
        }
    }
    
    // Also add some to hospital inventory
    $vaccineIds = Vaccine::pluck('id')->toArray();
    foreach ($vaccineIds as $vaccineId) {
        if (!$hospital->vaccines()->where('vaccine_id', $vaccineId)->exists()) {
            $hospital->vaccines()->attach($vaccineId, [
                'quantity' => rand(50, 200),
                'available_quantity' => rand(20, 100),
                'price' => rand(500, 2000),
            ]);
        }
    }
    
    return redirect()->route('hospital.vaccinations')
        ->with('success', 'Sample vaccination data generated successfully!');
}
    public function downloadVaccinationCertificate(VaccinationRecord $record)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        if ($record->appointment->hospital_id !== $hospital->id) {
            abort(403, 'Unauthorized action.');
        }
        
        if (!$record->certificate_path) {
            return redirect()->back()->with('error', 'No certificate available.');
        }
        
        return response()->download(storage_path('app/public/' . $record->certificate_path));
    }
public function search(Request $request)
{
    $cities = \App\Models\Hospital::pluck('city')->unique()->sort()->toArray();

    $query = \App\Models\Hospital::query();

    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    // Use paginate instead of get()
    $hospitals = $query->paginate(10); // 10 per page

    return view('patient.hospitals.search', compact('hospitals', 'cities'));
}

    public function generateVaccinationReport(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = VaccinationRecord::whereHas('appointment', function ($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id);
        })
        ->with(['appointment.patient', 'appointment.vaccine'])
        ->orderBy('vaccination_date', 'desc');
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('vaccination_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('vaccination_date', '<=', $request->date_to);
        }
        
        if ($request->has('vaccine_name') && $request->vaccine_name) {
            $query->where('vaccine_name', 'like', "%{$request->vaccine_name}%");
        }
        
        $vaccinationRecords = $query->get();
        
        $data = [
            'hospital' => $hospital,
            'vaccinationRecords' => $vaccinationRecords,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
            'generated_at' => now(),
        ];
        
        $pdf = PDF::loadView('hospital.reports.vaccination-report', $data);
        
        return $pdf->download('vaccination-report-' . date('Y-m-d') . '.pdf');
    }
    
    // ============ VACCINE INVENTORY ============
    public function vaccineInventory(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $vaccines = $hospital->vaccines()
            ->withPivot(['quantity', 'available_quantity', 'price'])
            ->orderBy('name')
            ->paginate(20);
        
        $allVaccines = Vaccine::whereNotIn('id', function ($query) use ($hospital) {
            $query->select('vaccine_id')
                ->from('hospital_vaccine')
                ->where('hospital_id', $hospital->id);
        })->get();
        
        $lowStockVaccines = $hospital->vaccines()
            ->wherePivot('available_quantity', '<', 10)
            ->withPivot(['available_quantity'])
            ->get();
        
        return view('hospital.vaccines.inventory', compact('vaccines', 'allVaccines', 'lowStockVaccines', 'hospital'));
    }
    
    public function addVaccineToInventory(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $request->validate([
            'vaccine_id' => 'required|exists:vaccines,id',
            'quantity' => 'required|integer|min:1',
            'available_quantity' => 'required|integer|min:0|lte:quantity',
            'price' => 'nullable|numeric|min:0',
        ]);
        
        if ($hospital->vaccines()->where('vaccine_id', $request->vaccine_id)->exists()) {
            return redirect()->back()->with('error', 'Vaccine already exists in inventory.');
        }
        
        $hospital->vaccines()->attach($request->vaccine_id, [
            'quantity' => $request->quantity,
            'available_quantity' => $request->available_quantity,
            'price' => $request->price ?? 0,
        ]);
        
        return redirect()->back()->with('success', 'Vaccine added to inventory successfully.');
    }
    
    public function updateVaccineStock(Request $request, Vaccine $vaccine)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $request->validate([
            'action' => 'required|in:add,remove',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $vaccinePivot = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first();
        
        if (!$vaccinePivot) {
            return redirect()->back()->with('error', 'Vaccine not found in inventory.');
        }
        
        $currentQuantity = $vaccinePivot->pivot->quantity;
        $currentAvailable = $vaccinePivot->pivot->available_quantity;
        
        if ($request->action === 'add') {
            $newQuantity = $currentQuantity + $request->quantity;
            $newAvailable = $currentAvailable + $request->quantity;
        } else {
            if ($currentAvailable < $request->quantity) {
                return redirect()->back()->with('error', 'Not enough available quantity to remove.');
            }
            
            $newQuantity = $currentQuantity - $request->quantity;
            $newAvailable = $currentAvailable - $request->quantity;
        }
        
        $hospital->vaccines()->updateExistingPivot($vaccine->id, [
            'quantity' => $newQuantity,
            'available_quantity' => $newAvailable,
        ]);
        
        return redirect()->back()->with('success', 'Vaccine stock updated successfully.');
    }
    
    public function removeVaccineFromInventory(Vaccine $vaccine)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $pendingAppointments = $hospital->appointments()
            ->where('vaccine_id', $vaccine->id)
            ->where('status', 'approved')
            ->where('type', 'vaccination')
            ->exists();
        
        if ($pendingAppointments) {
            return redirect()->back()->with('error', 'Cannot remove vaccine. There are pending vaccination appointments.');
        }
        
        $hospital->vaccines()->detach($vaccine->id);
        
        return redirect()->back()->with('success', 'Vaccine removed from inventory successfully.');
    }
    
    // ============ REPORTS ============
    public function reports()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyStats[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('D'),
                'appointments' => $hospital->appointments()
                    ->whereDate('appointment_date', $date)
                    ->count(),
                'tests' => TestResult::whereHas('appointment', function ($query) use ($hospital, $date) {
                    $query->where('hospital_id', $hospital->id)
                        ->whereDate('test_date', $date);
                })->count(),
                'vaccinations' => VaccinationRecord::whereHas('appointment', function ($query) use ($hospital, $date) {
                    $query->where('hospital_id', $hospital->id)
                        ->whereDate('vaccination_date', $date);
                })->count(),
            ];
        }
        
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'appointments' => $hospital->appointments()
                    ->whereMonth('appointment_date', $date->month)
                    ->whereYear('appointment_date', $date->year)
                    ->count(),
                'tests' => TestResult::whereHas('appointment', function ($query) use ($hospital, $date) {
                    $query->where('hospital_id', $hospital->id)
                        ->whereMonth('test_date', $date->month)
                        ->whereYear('test_date', $date->year);
                })->count(),
                'vaccinations' => VaccinationRecord::whereHas('appointment', function ($query) use ($hospital, $date) {
                    $query->where('hospital_id', $hospital->id)
                        ->whereMonth('vaccination_date', $date->month)
                        ->whereYear('vaccination_date', $date->year);
                })->count(),
            ];
        }
        
        $testResultsStats = [
            'positive' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'positive')->count(),
            'negative' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'negative')->count(),
            'inconclusive' => TestResult::whereHas('appointment', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->where('result', 'inconclusive')->count(),
        ];
        
        $vaccineStats = $hospital->vaccines()
            ->withPivot(['quantity', 'available_quantity'])
            ->get()
            ->map(function ($vaccine) {
                return [
                    'name' => $vaccine->name,
                    'total' => $vaccine->pivot->quantity,
                    'available' => $vaccine->pivot->available_quantity,
                    'percentage' => $vaccine->pivot->quantity > 0 ? 
                        round(($vaccine->pivot->available_quantity / $vaccine->pivot->quantity) * 100, 2) : 0,
                ];
            });
        
        return view('hospital.reports.index', compact(
            'hospital', 
            'dailyStats', 
            'monthlyStats', 
            'testResultsStats',
            'vaccineStats'
        ));
    }
    
    // ============ HELPER METHODS ============
    public function pendingAppointments(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = $hospital->appointments()
            ->with(['patient', 'vaccine'])
            ->where('status', 'pending');
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $appointments = $query->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->paginate(20);
        
        return view('hospital.appointments.pending', compact('appointments', 'hospital'));
    }
    
    public function approvedAppointments(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = $hospital->appointments()
            ->with(['patient', 'vaccine'])
            ->where('status', 'approved');
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $appointments = $query->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->paginate(20);
        
        return view('hospital.appointments.approved', compact('appointments', 'hospital'));
    }
    
    public function completedAppointments(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = $hospital->appointments()
            ->with(['patient', 'vaccine'])
            ->where('status', 'completed');
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);
        
        return view('hospital.appointments.completed', compact('appointments', 'hospital'));
    }
    
    public function cancelledAppointments(Request $request)
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $query = $hospital->appointments()
            ->with(['patient', 'vaccine'])
            ->where('status', 'cancelled');
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);
        
        return view('hospital.appointments.cancelled', compact('appointments', 'hospital'));
    }
    
    public function todayAppointments()
    {
        $user = Auth::user();
        $hospital = Hospital::where('user_id', $user->id)->firstOrFail();
        
        $appointments = $hospital->appointments()
            ->with(['patient', 'vaccine'])
            ->whereDate('appointment_date', today())
            ->where('status', 'approved')
            ->orderBy('appointment_time')
            ->get();
        
        return view('hospital.appointments.today', compact('appointments', 'hospital'));
    }
}