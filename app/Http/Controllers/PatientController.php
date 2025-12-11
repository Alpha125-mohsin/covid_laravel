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
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;

class PatientController extends Controller
{
    /**
     * Patient Dashboard
     */
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();
        $stats = [
            'total_appointments' => $user->appointments()->count(),
            'pending_appointments' => $user->appointments()->where('status', 'pending')->count(),
            'upcoming_appointments' => $user->appointments()
                ->where('status', 'approved')
                ->whereDate('appointment_date', '>=', today())
                ->count(),
            'approved_appointments' => $user->appointments()->where('status', 'approved')->count(),
            'test_results' => $user->testResults()->count(),
            'vaccination_records' => $user->vaccinationRecords()->count(),
            'total_vaccine_doses' => $user->vaccinationRecords()->count(), // Add this back
        ];

        /** @var Collection $upcomingAppointments */
        $upcomingAppointments = $user->appointments()
            ->with('hospital')
            ->where('status', 'approved')
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        /** @var Collection $recentTestResults */
        $recentTestResults = $user->testResults()
            ->latest('test_date')
            ->take(5)
            ->get();

        return view('patient.dashboard', compact('stats', 'upcomingAppointments', 'recentTestResults'));
    }

    /**
     * Search Hospitals
     */
    public function searchHospitals(Request $request)
    {
        try {
            // Start query with approved hospitals only
            $query = Hospital::where('status', 'approved')->with('vaccines');

            // Apply city filter
            if ($request->filled('city') && $request->city != 'Enter city name') {
                $query->where('city', 'like', '%' . trim($request->city) . '%');
            }

            // Apply hospital name filter
            if ($request->filled('search') && $request->search != 'Search hospital name') {
                $query->where('hospital_name', 'like', '%' . trim($request->search) . '%');
            }

            // Apply state filter
            if ($request->filled('state') && $request->state != 'Enter state') {
                $query->where('state', 'like', '%' . trim($request->state) . '%');
            }

            // Apply service type filter
            if ($request->filled('service_type') && $request->service_type != '' && $request->service_type != 'All Services') {
                if ($request->service_type == 'vaccination') {
                    // Filter hospitals that have vaccines available
                    $query->whereHas('availableVaccines');
                } elseif ($request->service_type == 'test') {
                    // For test, we assume all approved hospitals can do tests
                    // You might want to add a specific field for test availability
                    // $query->where('offers_testing', true);
                }
            }

            // Get distinct cities for dropdown
            $cities = Hospital::where('status', 'approved')
                ->distinct('city')
                ->orderBy('city')
                ->pluck('city');

            // Execute query
            $hospitals = $query->paginate(12);

            // Debug info
            if (app()->environment('local')) {
                \Log::info('Hospital Search', [
                    'filters' => $request->all(),
                    'results' => $hospitals->count(),
                    'query' => $query->toSql()
                ]);
            }

            return view('patient.hospitals.search', compact('hospitals', 'cities'));
        } catch (\Exception $e) {
            \Log::error('Hospital search error: ' . $e->getMessage());
            return back()->with('error', 'Error searching hospitals. Please try again.');
        }
    }

    /**
     * View Hospital Details
     */
    public function showHospital(Hospital $hospital)
    {
        $hospital->load('vaccines');
        $availableVaccines = $hospital->availableVaccines()->get();

        return view('patient.hospitals.show', compact('hospital', 'availableVaccines'));
    }

    /**
     * Create Appointment Form
     */
    public function createAppointment(Hospital $hospital)
    {
        // Check if hospital is approved
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved for appointments.');
        }

        $availableVaccines = $hospital->availableVaccines()->get();

        return view('patient.appointments.create', compact('hospital', 'availableVaccines'));
    }

    /**
     * Store Appointment
     */


    public function checkHospitalAvailability(Hospital $hospital)
    {
        return response()->json([
            'available_for_test' => true, // Or check from database
            'available_for_vaccination' => $hospital->availableVaccines()->count() > 0,
            'available_slots_today' => $hospital->appointments()
                ->whereDate('appointment_date', today())
                ->whereIn('status', ['pending', 'approved'])
                ->count(),
        ]);
    }
    // Alternative enhanced search method with services

    /**
     * Enhanced Hospital Search with Services
     */
    public function searchHospitalsEnhanced(Request $request)
    {
        $query = Hospital::where('status', 'approved')
            ->with(['services', 'availableVaccines']);

        // City filter
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Hospital name filter
        if ($request->filled('hospital_name')) {
            $query->where('hospital_name', 'like', '%' . $request->hospital_name . '%');
        }

        // State filter
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

        // Service type filter
        if ($request->filled('service_type')) {
            if ($request->service_type == 'test') {
                $query->whereHas('services', function ($q) {
                    $q->where('name', 'COVID-19 Test')->where('is_available', true);
                });
            } elseif ($request->service_type == 'vaccination') {
                $query->where(function ($q) {
                    $q->whereHas('services', function ($sq) {
                        $sq->where('name', 'Vaccination')->where('is_available', true);
                    })->orWhereHas('availableVaccines');
                });
            }
        }

        $hospitals = $query->paginate(12);
        $cities = Hospital::where('status', 'approved')
            ->distinct('city')
            ->pluck('city')
            ->sort();

        return view('patient.hospitals.search', compact('hospitals', 'cities'));
    }
    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'vaccine_id' => 'nullable|exists:vaccines,id',
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'nullable|string|max:500',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Check if user is patient
        if ($user->role !== 'patient') {
            return redirect()->back()->with('error', 'Only patients can book appointments.');
        }

        // Check hospital status
        $hospital = Hospital::findOrFail($validated['hospital_id']);
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved.');
        }

        // For vaccination appointments, check vaccine availability
        if ($validated['type'] === 'vaccination' && isset($validated['vaccine_id'])) {
            $vaccine = Vaccine::findOrFail($validated['vaccine_id']);

            // Check if hospital has this vaccine
            $hospitalVaccine = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first();

            if (!$hospitalVaccine || $hospitalVaccine->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Selected vaccine is not available at this hospital.');
            }
        }

        // Check for existing appointment at same time
        $existingAppointment = Appointment::where('patient_id', $user->id)
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingAppointment) {
            return redirect()->back()->with('error', 'You already have an appointment at this time.');
        }

        try {
            $appointment = Appointment::create([
                'patient_id' => $user->id,
                'hospital_id' => $validated['hospital_id'],
                'vaccine_id' => $validated['type'] === 'vaccination' ? $validated['vaccine_id'] : null,
                'type' => $validated['type'],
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

    /**
     * View Appointments List
     */
    public function appointments()
    {
        /** @var User $user */
        $user = Auth::user();

        $appointments = $user->appointments()
            ->with(['hospital', 'vaccine'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(15);

        return view('patient.appointments.index', compact('appointments'));
    }

    /**
     * View Upcoming Appointments
     */
    public function upcomingAppointments()
    {
        /** @var User $user */
        $user = Auth::user();

        $appointments = $user->appointments()
            ->with(['hospital', 'vaccine'])
            ->where('status', 'approved')
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(15);

        return view('patient.appointments.upcoming', compact('appointments'));
    }

    /**
     * View Past Appointments
     */
    public function pastAppointments()
    {
        /** @var User $user */
        $user = Auth::user();

        $appointments = $user->appointments()
            ->with(['hospital', 'vaccine'])
            ->where(function ($query) {
                $query->where('status', 'completed')
                    ->orWhere('status', 'cancelled')
                    ->orWhereDate('appointment_date', '<', today());
            })
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(15);

        return view('patient.appointments.past', compact('appointments'));
    }

    /**
     * View Appointment Details
     */
    public function showAppointment(Appointment $appointment)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization
        if ($appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $appointment->load(['hospital', 'vaccine', 'testResult', 'vaccinationRecord']);

        return view('patient.appointments.show', compact('appointment'));
    }

    /**
     * Cancel Appointment
     */
    public function cancelAppointment(Request $request, Appointment $appointment)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization
        if ($appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if appointment can be cancelled
        if (
            !in_array($appointment->status, ['pending', 'approved']) ||
            $appointment->appointment_date < now()
        ) {
            return redirect()->back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update([
            'status' => 'cancelled',
            'notes' => $request->input('reason') ?? 'Cancelled by patient'
        ]);

        // If it was a vaccination appointment, restore vaccine quantity
        if ($appointment->type === 'vaccination' && $appointment->vaccine_id) {
            $hospital = $appointment->hospital;
            $vaccine = $appointment->vaccine;

            $pivot = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first()->pivot;
            $pivot->available_quantity += 1;
            $pivot->save();
        }

        return redirect()->back()->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * View Test Results
     */
    public function testResults()
    {
        /** @var User $user */
        $user = Auth::user();

        $testResults = $user->testResults()
            ->with('appointment.hospital')
            ->orderBy('test_date', 'desc')
            ->paginate(15);

        return view('patient.test-results.index', compact('testResults'));
    }

    /**
     * View Test Result Details
     */
    public function testResultDetails(TestResult $testResult)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization
        if ($testResult->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $testResult->load(['appointment.hospital']);

        return view('patient.test-results.show', compact('testResult'));
    }

    /**
     * Download Test Result
     */
    public function downloadTestResult(TestResult $testResult)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization
        if ($testResult->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        // TODO: Implement PDF generation/download
        return redirect()->back()->with('info', 'Download feature coming soon.');
    }

    /**
     * View Vaccination Records
     */
    public function vaccinationRecords(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Build query for vaccination records
        $query = $user->vaccinationRecords()
            ->with(['appointment.hospital', 'appointment.vaccine']);

        // Apply filters
        if ($request->has('vaccine_id') && $request->vaccine_id) {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->where('vaccine_id', $request->vaccine_id);
            });
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('vaccination_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('vaccination_date', '<=', $request->date_to);
        }

        if ($request->has('dose_number') && $request->dose_number) {
            $query->where('dose_number', $request->dose_number);
        }

        $records = $query->orderBy('vaccination_date', 'desc')->paginate(15);

        return view('patient.vaccination-records.index', compact('records'));
    }

    /**
     * View Vaccination Record Details
     */
    public function vaccinationRecordDetails(VaccinationRecord $record)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization through appointment
        if ($record->appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $record->load(['appointment.hospital', 'appointment.vaccine']);

        return view('patient.vaccination-records.show', compact('record'));
    }

    /**
     * Download Vaccination Certificate
     */
    public function downloadVaccinationCertificate(VaccinationRecord $record)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check authorization
        if ($record->appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        // TODO: Implement PDF generation/download
        return redirect()->back()->with('info', 'Download feature coming soon.');
    }

    /**
     * View Profile
     */
    public function profile()
    {
        /** @var User $user */
        $user = Auth::user();

        // Add some statistics for the profile page
        $stats = [
            'total_appointments' => $user->appointments()->count(),
            'test_appointments' => $user->appointments()->where('type', 'test')->count(),
            'vaccination_appointments' => $user->appointments()->where('type', 'vaccination')->count(),
            'pending_appointments' => $user->appointments()->where('status', 'pending')->count(),
            'test_results' => $user->testResults()->count(),
            'vaccination_records' => $user->vaccinationRecords()->count(),
        ];

        return view('patient.profile.index', compact('user', 'stats'));
    }

    /**
     * Edit Profile Form
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('patient.profile.edit', compact('user'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
        ]);

        $user->update($validated);

        return redirect()->route('patient.profile')
            ->with('success', 'Profile updated successfully.');
    }


    /**
     * Delete Account
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        /** @var User $user */
        $user = Auth::user();
        Auth::logout();

        $user->delete();

        return redirect()->route('home')
            ->with('success', 'Your account has been deleted successfully.');
    }

    /**
     * View Appointment details by ID (for backward compatibility)
     */
    public function appointmentDetails($id)
    {
        /** @var User $user */
        $user = Auth::user();

        $appointment = Appointment::with(['hospital', 'vaccine', 'testResult', 'vaccinationRecord'])
            ->findOrFail($id);

        // Check authorization
        if ($appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('patient.appointments.show', compact('appointment'));
    }

    /**
     * View Hospital details by ID (for backward compatibility)
     */
    public function hospitalDetails($id)
    {
        $hospital = Hospital::with('vaccines')->findOrFail($id);
        $availableVaccines = $hospital->availableVaccines()->get();

        return view('patient.hospitals.show', compact('hospital', 'availableVaccines'));
    }

    /**
     * View Test Result details by ID (for backward compatibility)
     */
    public function testResultDetailsById($id)
    {
        /** @var User $user */
        $user = Auth::user();

        $testResult = TestResult::with(['appointment.hospital'])->findOrFail($id);

        // Check authorization
        if ($testResult->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('patient.test-results.show', compact('testResult'));
    }

    /**
     * View Vaccination Record details by ID (for backward compatibility)
     */
    public function vaccinationRecordDetailsById($id)
    {
        /** @var User $user */
        $user = Auth::user();

        $record = VaccinationRecord::with(['appointment.hospital', 'appointment.vaccine'])->findOrFail($id);

        // Check authorization through appointment
        if ($record->appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('patient.vaccination-records.show', compact('record'));
    }

    /**
     * Book appointment with hospital ID (for backward compatibility)
     */
    public function bookAppointment(Request $request, $hospitalId)
    {
        $validated = $request->validate([
            'type' => 'required|in:test,vaccination',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'vaccine_id' => 'nullable|exists:vaccines,id',
            'reason' => 'nullable|string|max:500',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Check if user is patient
        if ($user->role !== 'patient') {
            return redirect()->back()->with('error', 'Only patients can book appointments.');
        }

        // Check hospital status
        $hospital = Hospital::findOrFail($hospitalId);
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved.');
        }

        // For vaccination appointments, check vaccine availability
        if ($validated['type'] === 'vaccination' && isset($validated['vaccine_id'])) {
            $vaccine = Vaccine::findOrFail($validated['vaccine_id']);

            // Check if hospital has this vaccine
            $hospitalVaccine = $hospital->vaccines()->where('vaccine_id', $vaccine->id)->first();

            if (!$hospitalVaccine || $hospitalVaccine->pivot->available_quantity <= 0) {
                return redirect()->back()->with('error', 'Selected vaccine is not available at this hospital.');
            }
        }

        // Check for existing appointment at same time
        $existingAppointment = Appointment::where('patient_id', $user->id)
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingAppointment) {
            return redirect()->back()->with('error', 'You already have an appointment at this time.');
        }

        try {
            $appointment = Appointment::create([
                'patient_id' => $user->id,
                'hospital_id' => $hospitalId,
                'vaccine_id' => $validated['type'] === 'vaccination' ? $validated['vaccine_id'] : null,
                'type' => $validated['type'],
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

    /**
     * Show booking form (for backward compatibility)
     */
    public function showBookingForm($hospitalId)
    {
        $hospital = Hospital::with('vaccines')->findOrFail($hospitalId);

        // Check if hospital is approved
        if ($hospital->status !== 'approved') {
            return redirect()->back()->with('error', 'This hospital is not approved for appointments.');
        }

        $availableVaccines = $hospital->availableVaccines()->get();

        return view('patient.appointments.create', compact('hospital', 'availableVaccines'));
    }
}
