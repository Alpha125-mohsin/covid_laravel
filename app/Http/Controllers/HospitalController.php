<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\Appointment;
use App\Models\TestResult;
use App\Models\VaccinationRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Add this import

class HospitalController extends Controller
{
    public function dashboard()
    {
        $hospital = Auth::user()->hospital;

        // FIXED: Use correct table reference for sum
        $availableVaccines = DB::table('hospital_vaccine')
            ->where('hospital_id', $hospital->id)
            ->sum('quantity');

        $stats = [
            'total_appointments' => Appointment::where('hospital_id', $hospital->id)->count(),
            'today_appointments' => Appointment::where('hospital_id', $hospital->id)
                ->whereDate('appointment_date', today())
                ->count(),
            'pending_requests' => Appointment::where('hospital_id', $hospital->id)
                ->where('status', 'pending')
                ->count(),
            'available_vaccines' => $availableVaccines // Use the fixed variable
        ];

        $recentAppointments = Appointment::with(['patient', 'vaccine'])
            ->where('hospital_id', $hospital->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('hospital.dashboard', compact('stats', 'recentAppointments', 'hospital'));
    }

    // Patient Management
    public function patients(Request $request)
{
    $hospital = Auth::user()->hospital;
    
    if (!$hospital) {
        return redirect()->route('hospital.dashboard')->withErrors(['error' => 'Hospital not found.']);
    }
    
    // Build the query
    $query = User::where('role', 'patient')
        ->whereHas('appointments', function($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id)
                  ->where('type', 'test')  // Only test appointments
                  ->where('status', 'approved');  // Only approved
        });
    
    // Add search functionality
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }
    
    // Get the patients with their appointment counts
    $patients = $query->withCount(['appointments' => function($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id)
                  ->where('type', 'test')  // Only test appointments
                  ->where('status', 'approved');  // Only approved
        }])
        ->with(['appointments' => function($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id)
                  ->where('type', 'test')  // Only test appointments
                  ->where('status', 'approved')  // Only approved
                  ->orderBy('appointment_date', 'desc')
                  ->limit(5);
        }])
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

                // Also update pivot table quantity
                DB::table('hospital_vaccine')
                    ->where('hospital_id', $appointment->hospital_id)
                    ->where('vaccine_id', $appointment->vaccine_id)
                    ->decrement('quantity', 1);
            }
        }

        $appointment->save();

        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }

    // Test Results
    // In HospitalController.php, update the testResults method:
    public function testResults(Request $request)
    {
        $hospital = Auth::user()->hospital;

        $query = Appointment::with(['patient', 'testResult'])
            ->where('hospital_id', $hospital->id)
            ->where('type', 'test')
            ->where('status', 'approved');

        // Add search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Add date filter
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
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
    // public function vaccinations()
    // {
    //     $hospital = Auth::user()->hospital;

    //     $appointments = Appointment::with(['patient', 'vaccine', 'vaccinationRecord'])
    //         ->where('hospital_id', $hospital->id)
    //         ->where('type', 'vaccination')
    //         ->where('status', 'approved')
    //         ->paginate(10);

    //     return view('hospital.vaccinations.index', compact('appointments'));
    // }
    // In HospitalController.php, update the vaccinations method:
    public function vaccinations(Request $request)
    {
        $hospital = Auth::user()->hospital;

        $query = Appointment::with(['patient', 'vaccine', 'vaccinationRecord'])
            ->where('hospital_id', $hospital->id)
            ->where('type', 'vaccination')
            ->where('status', 'approved');

        // Add search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Add vaccine filter
        if ($request->has('vaccine_id') && $request->vaccine_id != '') {
            $query->where('vaccine_id', $request->vaccine_id);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(10);

        // Get vaccines for filter (optional)
        $vaccines = Vaccine::where('status', 'available')->get();

        return view('hospital.vaccinations.index', compact('appointments', 'vaccines'));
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

    // Vaccine Inventory - FIXED METHODS
    public function vaccines()
    {
        $hospital = Auth::user()->hospital;
        $vaccines = Vaccine::where('status', 'available')->get();

        // Get hospital vaccines with pivot quantity
        $hospitalVaccines = $hospital->vaccines()
            ->withPivot('quantity')
            ->get()
            ->keyBy('id'); // Key by ID for easier access

        return view('hospital.vaccines.index', compact('vaccines', 'hospitalVaccines', 'hospital'));
    }

    public function updateVaccineInventory(Request $request)
    {
        $request->validate([
            'vaccines' => 'required|array',
            'vaccines.*.vaccine_id' => 'required|exists:vaccines,id',
            'vaccines.*.quantity' => 'required|integer|min:0'
        ]);

        $hospital = Auth::user()->hospital;

        // Prepare sync data
        $syncData = [];
        foreach ($request->vaccines as $vaccineData) {
            if (isset($vaccineData['quantity']) && $vaccineData['quantity'] > 0) {
                $syncData[$vaccineData['vaccine_id']] = ['quantity' => $vaccineData['quantity']];
            }
        }

        // Sync the data (this will update existing and add new)
        $hospital->vaccines()->sync($syncData);

        return redirect()->back()->with('success', 'Vaccine inventory updated successfully.');
    }

    // NEW METHOD: Update single vaccine quantity
    public function updateVaccineQuantity(Request $request)
    {
        $request->validate([
            'vaccine_id' => 'required|exists:vaccines,id',
            'quantity' => 'required|integer|min:0'
        ]);

        $hospital = Auth::user()->hospital;

        // Update or attach the vaccine with quantity
        $hospital->vaccines()->syncWithoutDetaching([
            $request->vaccine_id => ['quantity' => $request->quantity]
        ]);

        return redirect()->back()->with('success', 'Vaccine quantity updated successfully.');
    }

    // NEW METHOD: Get vaccine details for hospital
    public function getVaccineDetails()
    {
        $hospital = Auth::user()->hospital;

        $vaccines = $hospital->vaccines()
            ->withPivot('quantity')
            ->get();

        return response()->json([
            'success' => true,
            'vaccines' => $vaccines,
            'total_quantity' => DB::table('hospital_vaccine')
                ->where('hospital_id', $hospital->id)
                ->sum('quantity')
        ]);
    }
}
