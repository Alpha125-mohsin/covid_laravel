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
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;





class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_hospitals' => Hospital::where('status', 'approved')->count(),
            'total_appointments' => Appointment::count(),
            'pending_hospitals' => Hospital::where('status', 'pending')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'vaccinated_patients' => VaccinationRecord::distinct('appointment_id')->count(),
            'positive_cases' => TestResult::where('result', 'positive')->count(),
            'available_vaccines' => Vaccine::where('available_doses', '>', 0)->count()
        ];

        $recentAppointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentPatients = User::where('role', 'patient')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentHospitals = Hospital::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'recentPatients', 'recentHospitals'));
    }

    public function editProfile()
{
    $admin = auth()->user();
    return view('admin.profile.edit', compact('admin'));
}

    // ============ PATIENT MANAGEMENT ============
    public function patients(Request $request)
    {
        $query = User::where('role', 'patient');

        // Apply filters
        if ($request->has('city') && $request->city != '') {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $patients = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.patients.index', compact('patients'));
    }

    public function patientDetails($id)
    {
        $patient = User::with([
            'appointments' => function ($query) {
                $query->with(['hospital', 'testResult', 'vaccinationRecord', 'vaccine']);
            },
            'testResults' => function ($query) {
                $query->with(['appointment.hospital']);
            },
            'vaccinationRecords' => function ($query) {
                $query->with(['appointment.hospital', 'appointment.vaccine']);
            }
        ])->findOrFail($id);

        $patientStats = [
            'total_appointments' => $patient->appointments->count(),
            'test_appointments' => $patient->appointments->where('type', 'test')->count(),
            'vaccination_appointments' => $patient->appointments->where('type', 'vaccination')->count(),
            'positive_tests' => $patient->testResults->where('result', 'positive')->count(),
            'total_vaccine_doses' => $patient->vaccinationRecords->count(),
        ];

        return view('admin.patients.show', compact('patient', 'patientStats'));
    }

    // ✅ ADDED: Show edit form for patient
    public function patientEdit($id)
    {
        $patient = User::where('role', 'patient')->findOrFail($id);
        return view('admin.patients.edit', compact('patient'));
    }

    // ✅ ADDED: Update patient
    public function patientUpdate(Request $request, $id)
    {
        $patient = User::where('role', 'patient')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other'
        ]);

        $patient->update($validated);

        return redirect()->route('admin.patients')
            ->with('success', 'Patient updated successfully.');
    }

    // ✅ ADDED: Delete patient
    public function patientDestroy($id)
    {
        $patient = User::where('role', 'patient')->findOrFail($id);
        $patient->delete();

        return redirect()->route('admin.patients')
            ->with('success', 'Patient deleted successfully.');
    }

    public function updatePatientStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);

        $patient = User::findOrFail($id);
        $patient->status = $request->status;
        $patient->save();

        return redirect()->back()->with('success', 'Patient status updated successfully.');
    }

    // ============ HOSPITAL MANAGEMENT ============
    public function hospitals(Request $request)
    {
        $query = Hospital::with(['user', 'vaccines']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('city') && $request->city != '') {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('state') && $request->state != '') {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('hospital_name', 'like', '%' . $search . '%')
                    ->orWhere('license_number', 'like', '%' . $search . '%')
                    ->orWhere('contact_person', 'like', '%' . $search . '%')
                    ->orWhere('contact_phone', 'like', '%' . $search . '%');
            });
        }

        $query->withCount(['appointments' => function ($q) {
            $q->where('status', 'completed');
        }]);

        $hospitals = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.hospitals.index', compact('hospitals'));
    }


    public function hospitalDetails($id)
    {
        $hospital = Hospital::with([
            'user',
            'vaccines' => function ($query) {
                $query->withPivot('quantity');
            },
            'appointments' => function ($query) {
                $query->with(['patient', 'vaccine', 'testResult', 'vaccinationRecord'])
                    ->orderBy('appointment_date', 'desc')
                    ->limit(10);
            }
        ])->findOrFail($id);

        $stats = [
            'total_appointments' => $hospital->appointments()->count(),
            'pending_appointments' => $hospital->appointments()->where('status', 'pending')->count(),
            'completed_tests' => $hospital->appointments()->where('type', 'test')->where('status', 'completed')->count(),
            'completed_vaccinations' => $hospital->appointments()->where('type', 'vaccination')->where('status', 'completed')->count(),
            'total_vaccines' => $hospital->vaccines()->sum('hospital_vaccine.quantity'),
            'available_vaccine_types' => $hospital->vaccines()->count(),
        ];

        return view('admin.hospitals.show', compact('hospital', 'stats'));
    }

    public function updateHospital(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);

        $request->validate([
            'hospital_name' => 'required|string|max:255',
            'license_number' => 'required|string|max:100',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10'
        ]);

        $hospital->update($request->only([
            'hospital_name',
            'license_number',
            'contact_person',
            'contact_phone',
            'address',
            'city',
            'state',
            'pincode'
        ]));

        return redirect()->back()->with('success', 'Hospital details updated successfully.');
    }
    public function updateHospitalStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended'
        ]);

        $hospital = Hospital::findOrFail($id);
        $hospital->status = $request->status;
        $hospital->save();

        // Update associated user status if exists
        if ($hospital->user) {
            // Map hospital status to user status
            $userStatusMap = [
                'approved' => 'active',
                'pending' => 'pending',
                'rejected' => 'inactive',
                'suspended' => 'suspended'
            ];

            $hospital->user->status = $userStatusMap[$request->status] ?? 'active';
            $hospital->user->save();
        }

        return redirect()->back()->with('success', 'Hospital status updated successfully.');
    }

    // ============ VACCINE MANAGEMENT ============
    // public function vaccines(Request $request)
    // {
    //     $query = Vaccine::query();

    //     if ($request->has('status') && $request->status != '') {
    //         $query->where('status', $request->status);
    //     }

    //     if ($request->has('manufacturer') && $request->manufacturer != '') {
    //         $query->where('manufacturer', 'like', '%' . $request->manufacturer . '%');
    //     }

    //     if ($request->has('search') && $request->search != '') {
    //         $query->where('name', 'like', '%' . $request->search . '%');
    //     }

    //     $vaccines = $query->orderBy('created_at', 'desc')
    //                       ->paginate(10);

    //     $vaccineStats = [
    //         'total_vaccines' => Vaccine::count(),
    //         'available_vaccines' => Vaccine::where('status', 'available')->count(),
    //         'total_doses' => Vaccine::sum('total_doses'),
    //         'available_doses' => Vaccine::sum('available_doses'),
    //     ];

    //     return view('admin.vaccines.index', compact('vaccines', 'vaccineStats'));
    // }

    public function vaccines(Request $request)
    {
        // ✅ Add this line to fix existing records (temporary)
        \App\Models\Vaccine::whereNull('doses_required')->orWhere('doses_required', 0)->update(['doses_required' => 2]);

        $query = Vaccine::query();

        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('manufacturer') && $request->manufacturer != '') {
            $query->where('manufacturer', 'like', '%' . $request->manufacturer . '%');
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $vaccines = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get total statistics
        $vaccineStats = [
            'total_vaccines' => Vaccine::count(),
            'available_vaccines' => Vaccine::where('status', 'available')->count(),
            'total_doses' => Vaccine::sum('total_doses'),
            'available_doses' => Vaccine::sum('available_doses'),
        ];

        return view('admin.vaccines.index', compact('vaccines', 'vaccineStats'));
    }

    public function createVaccine()
    {
        return view('admin.vaccines.create');
    }

    public function storeVaccine(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:vaccines,name',
            'manufacturer' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'doses_required' => 'required|integer|min:1|max:3',
            'total_doses' => 'required|integer|min:0',
            'available_doses' => 'required|integer|min:0|lte:total_doses',
            'status' => 'required|in:available,unavailable'
        ]);

        Vaccine::create($request->all());

        return redirect()->route('admin.vaccines')->with('success', 'Vaccine added successfully.');
    }

    public function editVaccine($id)
    {
        $vaccine = Vaccine::findOrFail($id);
        return view('admin.vaccines.edit', compact('vaccine'));
    }

    public function updateVaccine(Request $request, $id)
    {
        $vaccine = Vaccine::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:vaccines,name,' . $vaccine->id,
            'manufacturer' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'doses_required' => 'required|integer|min:1|max:3',
            'total_doses' => 'required|integer|min:0',
            'available_doses' => 'required|integer|min:0|lte:total_doses',
            'status' => 'required|in:available,unavailable'
        ]);

        $vaccine->update($request->all());

        return redirect()->route('admin.vaccines')->with('success', 'Vaccine updated successfully.');
    }
    public function updateVaccineStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,unavailable'
        ]);

        $vaccine = Vaccine::findOrFail($id);
        $vaccine->status = $request->status;
        $vaccine->save();

        return redirect()->back()->with('success', 'Vaccine status updated successfully.');
    }

    public function destroyVaccine($id)
    {
        $vaccine = Vaccine::findOrFail($id);

        if ($vaccine->appointments()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete vaccine. It has associated appointments.');
        }

        if ($vaccine->hospitals()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete vaccine. It is assigned to hospitals.');
        }

        $vaccine->delete();

        return redirect()->route('admin.vaccines')->with('success', 'Vaccine deleted successfully.');
    }





    // ============ REPORTS ============
    public function reports()
    {
        $reportStats = [
            'total_test_reports' => TestResult::count(),
            'total_vaccination_records' => VaccinationRecord::count(),
            'this_month_tests' => TestResult::whereMonth('test_date', now()->month)->count(),
            'this_month_vaccinations' => VaccinationRecord::whereMonth('vaccination_date', now()->month)->count(),
        ];

        return view('admin.reports.index', compact('reportStats'));
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:test,vaccination,appointments,hospitals,patients',
            'period' => 'required|in:today,week,month,year,custom',
            'export' => 'nullable|in:excel,pdf,view'
        ]);

        $exportFormat = $request->export ?? 'view';
        $reportType = $request->report_type;
        $period = $request->period;

        // Set date range
        if ($period === 'today') {
            $startDate = today();
            $endDate = today();
        } elseif ($period === 'week') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($period === 'month') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        } elseif ($period === 'year') {
            $startDate = now()->startOfYear();
            $endDate = now()->endOfYear();
        } else {
            $startDate = $request->start_date ?? now()->subMonth();
            $endDate = $request->end_date ?? now();
        }

        // Generate report based on type
        switch ($reportType) {
            case 'test':
                $data = TestResult::with(['appointment.patient', 'appointment.hospital'])
                    ->whereBetween('test_date', [$startDate, $endDate])
                    ->get();
                $title = 'COVID Test Reports';
                $view = 'admin.reports.test';
                break;

            case 'vaccination':
                $data = VaccinationRecord::with(['appointment.patient', 'appointment.hospital', 'appointment.vaccine'])
                    ->whereBetween('vaccination_date', [$startDate, $endDate])
                    ->get();
                $title = 'Vaccination Reports';
                $view = 'admin.reports.vaccination';
                break;

            case 'appointments':
                $data = Appointment::with(['patient', 'hospital', 'vaccine'])
                    ->whereBetween('appointment_date', [$startDate, $endDate])
                    ->get();
                $title = 'Appointment Reports';
                $view = 'admin.reports.appointments';
                break;

            case 'hospitals':
                $data = Hospital::with(['user', 'vaccines'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                $title = 'Hospital Reports';
                $view = 'admin.reports.hospitals';
                break;

            case 'patients':
                $data = User::where('role', 'patient')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                $title = 'Patient Reports';
                $view = 'admin.reports.patients';
                break;

            default:
                return redirect()->back()->with('error', 'Invalid report type.');
        }

        if ($exportFormat === 'excel') {
            return $this->exportToExcel($data, $reportType, $startDate, $endDate, $title);
        } elseif ($exportFormat === 'pdf') {
            return $this->exportToPDF($data, $reportType, $startDate, $endDate, $title);
        }

        return view($view, compact('data', 'startDate', 'endDate', 'title', 'reportType'));
    }

    private function exportToExcel($data, $type, $startDate, $endDate, $title)
    {
        $filename = strtolower(str_replace(' ', '_', $title)) . '_' . $startDate . '_to_' . $endDate . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $isFirstRow = true;
        foreach ($data as $row) {
            if ($isFirstRow) {
                echo implode("\t", array_keys($this->formatRow($row, $type))) . "\n";
                $isFirstRow = false;
            }
            echo implode("\t", array_values($this->formatRow($row, $type))) . "\n";
        }
        exit();
    }

    private function exportToPDF($data, $type, $startDate, $endDate, $title)
    {
        if (app()->bound('dompdf.wrapper')) {
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.reports.pdf-template', [
                'data' => $data,
                'type' => $type,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'title' => $title
            ]);

            $filename = strtolower(str_replace(' ', '_', $title)) . '_' . $startDate . '_to_' . $endDate . '.pdf';

            return $pdf->download($filename);
        }

        return response()->view('admin.reports.pdf-template', [
            'data' => $data,
            'type' => $type,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'title' => $title
        ])->header('Content-Type', 'text/html');
    }

    private function formatRow($row, $type)
    {
        switch ($type) {
            case 'test':
                return [
                    'Patient Name' => $row->appointment->patient->name ?? 'N/A',
                    'Hospital' => $row->appointment->hospital->hospital_name ?? 'N/A',
                    'Test Date' => $row->test_date,
                    'Result' => $row->result,
                    'Tested By' => $row->tested_by,
                    'Notes' => $row->notes ?? 'N/A'
                ];

            case 'vaccination':
                return [
                    'Patient Name' => $row->appointment->patient->name ?? 'N/A',
                    'Hospital' => $row->appointment->hospital->hospital_name ?? 'N/A',
                    'Vaccine' => $row->appointment->vaccine->name ?? 'N/A',
                    'Dose Number' => $row->dose_number,
                    'Vaccination Date' => $row->vaccination_date,
                    'Batch Number' => $row->batch_number,
                    'Administered By' => $row->administered_by
                ];

            case 'appointments':
                return [
                    'Patient' => $row->patient->name ?? 'N/A',
                    'Hospital' => $row->hospital->hospital_name ?? 'N/A',
                    'Type' => $row->type,
                    'Appointment Date' => $row->appointment_date,
                    'Status' => $row->status,
                    'Vaccine' => $row->vaccine->name ?? 'N/A'
                ];

            case 'hospitals':
                return [
                    'Hospital Name' => $row->hospital_name,
                    'License Number' => $row->license_number,
                    'Contact Person' => $row->contact_person,
                    'Phone' => $row->contact_phone,
                    'Address' => $row->address,
                    'City' => $row->city,
                    'State' => $row->state,
                    'Status' => $row->status
                ];

            case 'patients':
                return [
                    'Name' => $row->name,
                    'Email' => $row->email,
                    'Phone' => $row->phone ?? 'N/A',
                    'Address' => $row->address ?? 'N/A',
                    'City' => $row->city ?? 'N/A',
                    'State' => $row->state ?? 'N/A',
                    'Registered Date' => $row->created_at->format('Y-m-d')
                ];

            default:
                return [];
        }
    }

    // ============ BOOKINGS ============
    public function bookings(Request $request)
    {
        $query = Appointment::with(['patient', 'hospital', 'vaccine', 'testResult', 'vaccinationRecord']);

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

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($q2) use ($search) {
                    $q2->where('name', 'like', '%' . $search . '%');
                })
                    ->orWhereHas('hospital', function ($q2) use ($search) {
                        $q2->where('hospital_name', 'like', '%' . $search . '%');
                    });
            });
        }

        $hospitals = Hospital::where('status', 'approved')->get();

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(20);

        return view('admin.bookings.index', compact('appointments', 'hospitals'));
    }


    /**
     * Show pending appointments for admin approval
     */
    public function pendingAppointments(Request $request)
    {
        $query = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'pending');

        // Apply filters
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

        $appointments = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get hospitals for filter dropdown
        $hospitals = Hospital::where('status', 'approved')->get();

        return view('admin.appointments.pending', compact('appointments', 'hospitals'));
    }

    /**
     * Show approved appointments
     */
    public function approvedAppointments(Request $request)
    {
        $query = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'approved');

        // Apply filters (same as pending)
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
            ->paginate(20);

        $hospitals = Hospital::where('status', 'approved')->get();

        return view('admin.appointments.approved', compact('appointments', 'hospitals'));
    }

    /**
     * Show rejected appointments
     */
    public function rejectedAppointments(Request $request)
    {
        $query = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->where('status', 'rejected');

        // Apply filters
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('hospital_id') && $request->hospital_id != '') {
            $query->where('hospital_id', $request->hospital_id);
        }

        $appointments = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        $hospitals = Hospital::where('status', 'approved')->get();

        return view('admin.appointments.rejected', compact('appointments', 'hospitals'));
    }

    /**
     * Show appointment details
     */
    public function appointmentDetails($id)
    {
        $appointment = Appointment::with([
            'patient',
            'hospital',
            'vaccine',
            'testResult',
            'vaccinationRecord'
        ])->findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Approve appointment
     */
    public function approveAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Check if appointment is pending
        if ($appointment->status != 'pending') {
            return redirect()->back()->with('error', 'Only pending appointments can be approved.');
        }

        $appointment->status = 'approved';
        $appointment->save();

        // TODO: Send notification to patient and hospital

        return redirect()->route('admin.appointments.pending')
            ->with('success', 'Appointment approved successfully.');
    }

    /**
     * Reject appointment
     */
    public function rejectAppointment(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        $appointment = Appointment::findOrFail($id);

        // Check if appointment is pending
        if ($appointment->status != 'pending') {
            return redirect()->back()->with('error', 'Only pending appointments can be rejected.');
        }

        $appointment->status = 'rejected';
        $appointment->rejection_reason = $request->rejection_reason;
        $appointment->save();

        // TODO: Send notification to patient

        return redirect()->route('admin.appointments.pending')
            ->with('success', 'Appointment rejected successfully.');
    }

    // ============ ADMIN PROFILE ============
   public function profile()
{
    $admin = auth()->user();
    return view('admin.profile.view', compact('admin'));
}


   public function updateProfile(Request $request)
{
    $admin = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $admin->id,
        'phone' => 'nullable|string|max:20',
        'current_password' => 'nullable|required_with:new_password',
        'new_password' => 'nullable|min:8|confirmed'
    ]);

    $admin->name = $request->name;
    $admin->email = $request->email;
    $admin->phone = $request->phone;

    if ($request->filled('new_password')) {
        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }
        $admin->password = Hash::make($request->new_password);
    }

    $admin->save();

    return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
}
    // ============ DASHBOARD STATS API ============
    public function getDashboardStats()
    {
        $today = today();
        $yesterday = today()->subDay();

        $stats = [
            'today_appointments' => Appointment::whereDate('appointment_date', $today)->count(),
            'yesterday_appointments' => Appointment::whereDate('appointment_date', $yesterday)->count(),
            'new_patients_today' => User::where('role', 'patient')->whereDate('created_at', $today)->count(),
            'new_hospitals_today' => Hospital::whereDate('created_at', $today)->count(),
            'positive_cases_today' => TestResult::where('result', 'positive')->whereDate('test_date', $today)->count(),
            'vaccinations_today' => VaccinationRecord::whereDate('vaccination_date', $today)->count(),
        ];

        return response()->json($stats);
    }
}
