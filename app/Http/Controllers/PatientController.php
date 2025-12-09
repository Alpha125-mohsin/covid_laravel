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
        $user = Auth::user();

        $stats = [
            'total_appointments' => $user->appointments()->count(),
            'pending_appointments' => $user->appointments()->where('status', 'pending')->count(),
            'approved_appointments' => $user->appointments()->where('status', 'approved')->count(),
            'completed_appointments' => $user->appointments()->where('status', 'completed')->count(),
            'test_results' => $user->testResults()->count(),
            'vaccination_records' => $user->vaccinationRecords()->count(),
            'positive_tests' => $user->testResults()->where('result', 'positive')->count(),
            'total_vaccine_doses' => $user->vaccinationRecords()->count(),
        ];

        $upcomingAppointments = $user->appointments()
            ->with(['hospital', 'vaccine'])
            ->where('status', 'approved')
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date', 'asc')
            ->limit(5)
            ->get();

        $recentTestResults = $user->testResults()
            ->with(['appointment.hospital'])
            ->orderBy('test_date', 'desc')
            ->limit(5)
            ->get();

        return view('patient.dashboard', compact('stats', 'upcomingAppointments', 'recentTestResults'));
    }

    // Hospital Search
    public function searchHospitals(Request $request)
    {
        $query = Hospital::where('status', 'approved');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('hospital_name', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('state', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('city') && $request->city != '') {
            $query->where('city', $request->city);
        }

        // Filter by service type if specified
        if ($request->has('service_type') && $request->service_type != '') {
            $serviceType = $request->service_type;
            if ($serviceType == 'test') {
                // Hospitals that accept test appointments
                $query->whereHas('appointments', function ($q) {
                    $q->where('type', 'test');
                });
            } elseif ($serviceType == 'vaccination') {
                // Hospitals that have vaccines available
                $query->whereHas('vaccines', function ($q) {
                    $q->where('status', 'available');
                });
            }
        }

        $hospitals = $query->orderBy('hospital_name', 'asc')
            ->paginate(10);

        // Get distinct cities for filter
        $cities = Hospital::where('status', 'approved')
            ->distinct('city')
            ->pluck('city')
            ->filter()
            ->sort();

        return view('patient.hospitals.search', compact('hospitals', 'cities'));
    }

    public function hospitalDetails($id)
    {
        $hospital = Hospital::with(['vaccines' => function ($query) {
            $query->where('status', 'available');
        }])->findOrFail($id);

        $stats = [
            'total_appointments' => $hospital->appointments()->count(),
            'pending_appointments' => $hospital->appointments()->where('status', 'pending')->count(),
            'completed_appointments' => $hospital->appointments()->where('status', 'completed')->count(),
            'available_vaccine_types' => $hospital->vaccines()->count(),
        ];

        return view('patient.hospitals.show', compact('hospital', 'stats'));
    }

    // Appointment Booking
    public function bookAppointment(Request $request, $hospitalId)
    {
        $request->validate([
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'vaccine_id' => 'required_if:type,vaccination|exists:vaccines,id',
            'reason' => 'nullable|string|max:500'
        ]);

        $hospital = Hospital::findOrFail($hospitalId);

        // Check if appointment date is within hospital working hours (optional)
        $appointmentDate = Carbon::parse($request->appointment_date);
        if ($appointmentDate->isSunday()) {
            return redirect()->back()->with('error', 'Hospital is closed on Sundays.');
        }

        // Check vaccine availability if vaccination appointment
        if ($request->type == 'vaccination') {
            $vaccine = Vaccine::findOrFail($request->vaccine_id);
            if ($vaccine->available_doses <= 0) {
                return redirect()->back()->with('error', 'This vaccine is currently unavailable.');
            }

            // Check if patient has already taken this vaccine
            $existingVaccination = VaccinationRecord::whereHas('appointment', function ($q) use ($request) {
                $q->where('patient_id', Auth::id())
                    ->where('vaccine_id', $request->vaccine_id);
            })->get();

            // Check maximum doses
            $dosesTaken = $existingVaccination->count();
            if ($dosesTaken >= $vaccine->doses_required) {
                return redirect()->back()->with('error', 'You have already completed all required doses of this vaccine.');
            }
        }

        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'hospital_id' => $hospitalId,
            'vaccine_id' => $request->type == 'vaccination' ? $request->vaccine_id : null,
            'type' => $request->type,
            'appointment_date' => $request->appointment_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->route('patient.appointments')
            ->with('success', 'Appointment booked successfully! It will be reviewed by the hospital.');
    }
    public function showBookingForm($hospitalId)
    {
        $hospital = Hospital::with(['vaccines' => function ($query) {
            $query->where('status', 'available');
        }])->findOrFail($hospitalId);

        return view('patient.appointments.create', compact('hospital'));
    }
    // Appointment Management
    public function appointments(Request $request)
    {
        $user = Auth::user();

        $query = $user->appointments()->with(['hospital', 'vaccine']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('hospital_id') && $request->hospital_id != '') {
            $query->where('hospital_id', $request->hospital_id);
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('appointment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('appointment_date', '<=', $request->to_date);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('patient.appointments.index', compact('appointments'));
    }

    public function appointmentDetails($id)
    {
        $appointment = Appointment::with(['hospital', 'vaccine', 'testResult', 'vaccinationRecord'])
            ->where('patient_id', Auth::id())
            ->findOrFail($id);

        return view('patient.appointments.show', compact('appointment'));
    }

    public function cancelAppointment(Request $request, $id)
    {
        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500'
        ]);

        $appointment = Appointment::where('patient_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        // Only allow cancellation of pending or approved appointments
        if (!in_array($appointment->status, ['pending', 'approved'])) {
            return redirect()->back()->with('error', 'Cannot cancel this appointment.');
        }

        $appointment->status = 'cancelled';
        $appointment->cancellation_reason = $request->cancellation_reason;
        $appointment->save();

        return redirect()->route('patient.appointments')
            ->with('success', 'Appointment cancelled successfully.');
    }

    // Test Results
    public function testResults(Request $request)
    {
        $user = Auth::user();

        $query = $user->testResults()->with(['appointment.hospital']);

        if ($request->has('result') && $request->result != '') {
            $query->where('result', $request->result);
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('test_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('test_date', '<=', $request->to_date);
        }

        $testResults = $query->orderBy('test_date', 'desc')
            ->paginate(10);

        return view('patient.test-results.index', compact('testResults'));
    }

    public function testResultDetails($id)
    {
        $testResult = TestResult::with(['appointment.hospital'])
            ->whereHas('appointment', function ($query) {
                $query->where('patient_id', Auth::id());
            })
            ->findOrFail($id);

        // Get vaccination suggestions based on test result
        $vaccinationSuggestions = [];
        $recommendedTiming = '';

        if ($testResult->result == 'positive') {
            $vaccinationSuggestions = Vaccine::where('status', 'available')->get();
            $recommendedTiming = 'Wait at least 14 days after recovery before getting vaccinated.';
            $message = 'Based on your positive test result, we recommend getting vaccinated to build immunity against future infections.';
        } elseif ($testResult->result == 'negative') {
            $vaccinationSuggestions = Vaccine::where('status', 'available')->get();
            $recommendedTiming = 'You can get vaccinated immediately to maintain protection.';
            $message = 'Your test is negative. Consider getting vaccinated to protect yourself and others.';
        } else {
            $vaccinationSuggestions = Vaccine::where('status', 'available')->get();
            $recommendedTiming = 'Consult with your doctor before getting vaccinated.';
            $message = 'Your test result is inconclusive. Please consult with a healthcare provider.';
        }

        // Check if patient already has any vaccinations
        $existingVaccinations = VaccinationRecord::whereHas('appointment', function ($q) {
            $q->where('patient_id', Auth::id());
        })->with('appointment.vaccine')->get();

        $suggestions = [
            'vaccines' => $vaccinationSuggestions,
            'timing' => $recommendedTiming,
            'message' => $message,
            'existing_vaccinations' => $existingVaccinations,
        ];

        return view('patient.test-results.show', compact('testResult', 'suggestions'));
    }

    // Vaccination Records
    public function vaccinationRecords(Request $request)
    {
        $user = Auth::user();

        $query = $user->vaccinationRecords()->with(['appointment.hospital', 'appointment.vaccine']);

        if ($request->has('vaccine_id') && $request->vaccine_id != '') {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->where('vaccine_id', $request->vaccine_id);
            });
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('vaccination_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('vaccination_date', '<=', $request->to_date);
        }

        $vaccinationRecords = $query->orderBy('vaccination_date', 'desc')
            ->paginate(10);

        // Get all vaccines taken by patient for filter
        $vaccines = Vaccine::whereHas('appointments', function ($q) {
            $q->where('patient_id', Auth::id())
                ->whereHas('vaccinationRecord');
        })->distinct()->get();

        return view('patient.vaccination-records.index', compact('vaccinationRecords', 'vaccines'));
    }

    public function vaccinationRecordDetails($id)
    {
        $vaccinationRecord = VaccinationRecord::with(['appointment.hospital', 'appointment.vaccine'])
            ->whereHas('appointment', function ($query) {
                $query->where('patient_id', Auth::id());
            })
            ->findOrFail($id);

        // Get next dose recommendation if applicable
        $nextDose = null;
        $vaccine = $vaccinationRecord->appointment->vaccine;

        if ($vaccine && $vaccinationRecord->dose_number < $vaccine->doses_required) {
            $nextDoseNumber = $vaccinationRecord->dose_number + 1;
            $nextDoseDate = Carbon::parse($vaccinationRecord->vaccination_date)->addWeeks(4 * $nextDoseNumber);

            $nextDose = [
                'dose_number' => $nextDoseNumber,
                'recommended_date' => $nextDoseDate->format('Y-m-d'),
                'message' => "Your next dose (#{$nextDoseNumber}) is recommended on {$nextDoseDate->format('F d, Y')}"
            ];
        }

        return view('patient.vaccination-records.show', compact('vaccinationRecord', 'nextDose'));
    }

    // Profile Management
    public function profile()
    {
        $user = Auth::user();

        // Get additional statistics for profile
        $profileStats = [
            'total_appointments' => $user->appointments()->count(),
            'completed_appointments' => $user->appointments()->where('status', 'completed')->count(),
            'test_results' => $user->testResults()->count(),
            'vaccination_records' => $user->vaccinationRecords()->count(),
            'first_appointment' => $user->appointments()->orderBy('appointment_date')->first(),
            'last_appointment' => $user->appointments()->orderBy('appointment_date', 'desc')->first(),
        ];

        return view('patient.profile.view', compact('user', 'profileStats'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('patient.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'dob' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'blood_group' => 'nullable|string|max:10',
            'emergency_contact' => 'nullable|string|max:20',
            'emergency_contact_name' => 'nullable|string|max:255'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'blood_group' => $request->blood_group,
            'emergency_contact' => $request->emergency_contact,
            'emergency_contact_name' => $request->emergency_contact_name,
        ]);

        return redirect()->route('patient.profile')
            ->with('success', 'Profile updated successfully.');
    }

    // Account Deletion
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
            'confirm_delete' => 'required|accepted'
        ]);

        $user = Auth::user();

        // Check if user has active appointments
        $activeAppointments = $user->appointments()
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($activeAppointments > 0) {
            return redirect()->back()->with(
                'error',
                'Cannot delete account. You have active appointments. Please cancel them first.'
            );
        }

        // Soft delete the user
        $user->status = 'deleted';
        $user->email = 'deleted_' . time() . '_' . $user->email;
        $user->save();
        $user->delete();

        Auth::logout();

        return redirect()->route('home')
            ->with('success', 'Your account has been deleted successfully.');
    }

    // Additional Helper Methods
    public function downloadTestResult($id)
    {
        $testResult = TestResult::with(['appointment.hospital'])
            ->whereHas('appointment', function ($query) {
                $query->where('patient_id', Auth::id());
            })
            ->findOrFail($id);

        // In a real application, you would generate a PDF here
        // For now, we'll just return a success message

        return redirect()->back()
            ->with('success', 'Test result download initiated. This feature would generate a PDF in a real implementation.');
    }

    public function downloadVaccinationCertificate($id)
    {
        $vaccinationRecord = VaccinationRecord::with(['appointment.hospital', 'appointment.vaccine'])
            ->whereHas('appointment', function ($query) {
                $query->where('patient_id', Auth::id());
            })
            ->findOrFail($id);

        // In a real application, you would generate a certificate PDF here

        return redirect()->back()
            ->with('success', 'Vaccination certificate download initiated. This feature would generate a PDF in a real implementation.');
    }

    // Get patient medical summary
    public function medicalSummary()
    {
        $user = Auth::user();

        $summary = [
            'patient_info' => $user,
            'test_results' => $user->testResults()
                ->with('appointment.hospital')
                ->orderBy('test_date', 'desc')
                ->get(),
            'vaccination_records' => $user->vaccinationRecords()
                ->with(['appointment.hospital', 'appointment.vaccine'])
                ->orderBy('vaccination_date', 'desc')
                ->get(),
            'appointments' => $user->appointments()
                ->with(['hospital', 'vaccine'])
                ->orderBy('appointment_date', 'desc')
                ->get(),
            'latest_test' => $user->testResults()->orderBy('test_date', 'desc')->first(),
            'latest_vaccination' => $user->vaccinationRecords()->orderBy('vaccination_date', 'desc')->first(),
        ];

        // Calculate vaccination completion
        $vaccinesTaken = [];
        foreach ($summary['vaccination_records'] as $record) {
            $vaccineId = $record->appointment->vaccine_id;
            if (!isset($vaccinesTaken[$vaccineId])) {
                $vaccinesTaken[$vaccineId] = [
                    'vaccine' => $record->appointment->vaccine,
                    'doses' => []
                ];
            }
            $vaccinesTaken[$vaccineId]['doses'][] = $record;
        }

        return view('patient.medical-summary', compact('summary', 'vaccinesTaken'));
    }
}
