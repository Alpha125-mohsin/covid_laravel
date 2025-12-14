<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\Vaccination;
use App\Models\VaccinationRecord;
use App\Models\Vaccine;
use App\Models\TestResult;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;
use App\Exports\GenericExport;
use Maatwebsite\Excel\Concerns\FromCollection;


// Add Excel imports for v1.1.5
use Maatwebsite\Excel\Facades\Excel;




class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    /**
 * Export reports in Excel format for v1.1.5
 */
public function exportReport(Request $request)
{
    $validated = $request->validate([
        'report_type' => 'required|in:patients,hospitals,appointments,vaccinations',
        'period' => 'required|in:today,yesterday,this_week,last_week,this_month,last_month,this_year,custom',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
    ]);

    // Get date range based on period
    $dateRange = $this->getExportDateRange($validated['period'], $validated['start_date'] ?? null, $validated['end_date'] ?? null);
    
    // Get data based on report type
    $data = $this->getExportData($validated['report_type'], $dateRange['start'], $dateRange['end']);
    
    // Generate filename
    $filename = $this->getExportFilename($validated['report_type'], $validated['period'], $dateRange);
    
    // Create Excel file
    return Excel::create($filename, function($excel) use ($data, $validated) {
        // Set properties
        $excel->setTitle(ucfirst($validated['report_type']) . ' Report')
              ->setCreator('COVID Management System')
              ->setCompany('COVID Admin')
              ->setDescription('Report generated from COVID Management System');
        
        // Add data to sheet
        $excel->sheet('Report', function($sheet) use ($data, $validated) {
            // Add headers
            $headers = $this->getHeadersForReport($validated['report_type']);
            $sheet->appendRow($headers);
            
            // Add data rows
            foreach ($data as $item) {
                $row = $this->formatRowForExcel($item, $validated['report_type']);
                $sheet->appendRow($row);
            }
            
            // Style the sheet
            $sheet->freezeFirstRow();
            $sheet->cells('A1:' . $this->getLastColumn(count($headers)) . '1', function($cells) {
                $cells->setFontWeight('bold');
                $cells->setBackground('#4CAF50');
                $cells->setFontColor('#FFFFFF');
            });
            
            // Auto-size columns
            $sheet->setAutoSize(true);
        });
        
    })->export('xls');
}


public function generateReport(Request $request)
{
    $request->validate([
        'report_type' => 'required',
        'period' => 'required',
        'export_format' => 'required',
    ]);

    $report_type = $request->report_type;
    $period = $request->period;
    $export_format = $request->export_format;

    switch ($report_type) {
        case 'patients':
            $query = User::where('role', 'patient');
            break;
        case 'hospitals':
            $query = Hospital::query();
            break;
        case 'appointments':
            $query = Appointment::query();
            break;
        case 'tests':
            // Redirect to the dedicated test report method
            return $this->testResultsReport($request);
        case 'vaccinations':
            // Redirect to the dedicated vaccination report method
            return $this->vaccinationReport($request);
        default:
            return back()->with('error', 'Invalid report type');
    }

    // Filter by period (for patients, hospitals, appointments)
    switch ($period) {
        case 'today':
            $query->whereDate('created_at', today());
            break;
        case 'week':
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            break;
        case 'month':
            $query->whereMonth('created_at', now()->month);
            break;
        case 'year':
            $query->whereYear('created_at', now()->year);
            break;
        case 'all':
            break;
        default:
            return back()->with('error', 'Invalid period selected');
    }

    $records = $query->get();

    if ($export_format === 'view') {
        return view('admin.reports.view', compact('records', 'report_type', 'period'));
    } elseif ($export_format === 'csv') {
    $filename = $report_type . '_report_' . now()->format('Y-m-d_H-i-s') . '.csv';
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    $callback = function() use ($records) {
        $file = fopen('php://output', 'w');

        if ($records->count() > 0) {
            fputcsv($file, array_keys($records->first()->toArray()));
        }

        foreach ($records as $record) {
            fputcsv($file, $record->toArray());
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

}



public function testResultsReport(Request $request)
{
    $request->validate([
        'period' => 'required',
        'export_format' => 'required',
    ]);

    $period = $request->period;
    $export_format = $request->export_format;

    $query = TestResult::query();

    // Filter by period
    switch ($period) {
        case 'today':
            $query->whereDate('created_at', today());
            break;
        case 'week':
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            break;
        case 'month':
            $query->whereMonth('created_at', now()->month);
            break;
        case 'year':
            $query->whereYear('created_at', now()->year);
            break;
        case 'all':
            break;
        default:
            return back()->with('error', 'Invalid period selected');
    }

    $records = $query->get();

    if ($export_format === 'view') {
    return view('admin.reports.test-results', compact('records', 'period'));
} elseif ($export_format === 'csv') {
    $filename = 'test_results_report_' . now()->format('Y-m-d_H-i-s') . '.csv';
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    $callback = function() use ($records) {
        $file = fopen('php://output', 'w');

        // Add header row if there are records
        if ($records->count() > 0) {
            fputcsv($file, array_keys($records->first()->toArray()));
        }

        // Add all data rows
        foreach ($records as $record) {
            fputcsv($file, $record->toArray());
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
} else {
    return back()->with('error', 'Invalid export format selected');
}

}

 // at the top of AdminController

public function vaccinationReport(Request $request)
{
    $request->validate([
        'period' => 'required',
        'export_format' => 'required',
    ]);

    $period = $request->period;
    $export_format = $request->export_format;

    // Use the correct model
    $query = VaccinationRecord::query();

    // Filter by period
    switch ($period) {
        case 'today':
            $query->whereDate('created_at', today());
            break;
        case 'week':
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            break;
        case 'month':
            $query->whereMonth('created_at', now()->month);
            break;
        case 'year':
            $query->whereYear('created_at', now()->year);
            break;
        case 'all':
            break;
        default:
            return back()->with('error', 'Invalid period selected');
    }

    $records = $query->get();

    if ($export_format === 'view') {
        return view('admin.reports.vaccinations', compact('records', 'period'));
    } elseif ($export_format === 'csv') {
        $filename = 'vaccination_report_' . now()->format('Y-m-d_H-i-s') . '.csv';

        // If using plain CSV without Maatwebsite Excel
        $csv = fopen('php://memory', 'w');
        fputcsv($csv, array_keys($records->first()->toArray()));
        foreach ($records as $record) {
            fputcsv($csv, $record->toArray());
        }
        rewind($csv);
        return response()->streamDownload(function () use ($csv) {
            fpassthru($csv);
        }, $filename);
    }

    return back()->with('error', 'Invalid export format selected');
}




/**
 * Get export data based on type
 */
private function getExportData($type, $startDate = null, $endDate = null)
{
    switch ($type) {
        case 'patients':
            $query = User::where('role', 'patient');
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            return $query->get();
            
        case 'hospitals':
            $query = Hospital::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            return $query->get();
            
        case 'appointments':
            $query = Appointment::with(['patient', 'hospital', 'vaccine']);
            if ($startDate) {
                $query->whereDate('appointment_date', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('appointment_date', '<=', $endDate);
            }
            return $query->get();
            
        case 'vaccinations':
            $query = VaccinationRecord::query();
            if ($startDate) {
                $query->whereDate('vaccination_date', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('vaccination_date', '<=', $endDate);
            }
            return $query->get();
            
        default:
            return [];
    }
}

/**
 * Get headers for Excel based on report type
 */
private function getHeadersForReport($type)
{
    switch ($type) {
        case 'patients':
            return ['ID', 'Name', 'Email', 'Phone', 'Address', 'City', 'State', 'Pincode', 'Gender', 'Date of Birth', 'Registration Date'];
        case 'hospitals':
            return ['ID', 'Hospital Name', 'License Number', 'Contact Person', 'Phone', 'Address', 'City', 'State', 'Pincode', 'Status', 'Registration Date'];
        case 'appointments':
            return ['ID', 'Patient Name', 'Hospital Name', 'Type', 'Vaccine', 'Date', 'Time', 'Status', 'Reason', 'Booking Date'];
        case 'vaccinations':
            return ['ID', 'Patient ID', 'Appointment ID', 'Vaccine Name', 'Dose Number', 'Batch Number', 'Vaccination Date', 'Administered By', 'Notes', 'Record Date'];
        default:
            return [];
    }
}

/**
 * Format a row for Excel based on type
 */
private function formatRowForExcel($item, $type)
{
    switch ($type) {
        case 'patients':
            return [
                $item->id,
                $item->name,
                $item->email,
                $item->phone,
                $item->address,
                $item->city,
                $item->state,
                $item->pincode,
                $item->gender,
                $item->dob ? $item->dob->format('Y-m-d') : 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'hospitals':
            return [
                $item->id,
                $item->hospital_name,
                $item->license_number,
                $item->contact_person,
                $item->contact_phone,
                $item->address,
                $item->city,
                $item->state,
                $item->pincode,
                $item->status,
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'appointments':
            return [
                $item->id,
                optional($item->patient)->name ?? 'N/A',
                optional($item->hospital)->hospital_name ?? 'N/A',
                ucfirst($item->type),
                optional($item->vaccine)->name ?? 'N/A',
                $item->appointment_date,
                $item->appointment_time,
                ucfirst($item->status),
                $item->reason ?? 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'vaccinations':
            return [
                $item->id,
                $item->patient_id,
                $item->appointment_id,
                $item->vaccine_name,
                $item->dose_number,
                $item->batch_number,
                $item->vaccination_date,
                $item->administered_by,
                $item->notes ?? 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        default:
            return [];
    }
}

/**
 * Get date range for export
 */
private function getExportDateRange($period, $startDate = null, $endDate = null)
{
    $now = Carbon::now();
    
    switch ($period) {
        case 'today':
            return [
                'start' => $now->format('Y-m-d'),
                'end' => $now->format('Y-m-d'),
                'label' => 'Today'
            ];
            
        case 'yesterday':
            $yesterday = $now->copy()->subDay();
            return [
                'start' => $yesterday->format('Y-m-d'),
                'end' => $yesterday->format('Y-m-d'),
                'label' => 'Yesterday'
            ];
            
        case 'this_week':
            return [
                'start' => $now->startOfWeek()->format('Y-m-d'),
                'end' => $now->endOfWeek()->format('Y-m-d'),
                'label' => 'This Week'
            ];
            
        case 'last_week':
            $lastWeek = $now->copy()->subWeek();
            return [
                'start' => $lastWeek->startOfWeek()->format('Y-m-d'),
                'end' => $lastWeek->endOfWeek()->format('Y-m-d'),
                'label' => 'Last Week'
            ];
            
        case 'this_month':
            return [
                'start' => $now->startOfMonth()->format('Y-m-d'),
                'end' => $now->endOfMonth()->format('Y-m-d'),
                'label' => 'This Month'
            ];
            
        case 'last_month':
            $lastMonth = $now->copy()->subMonth();
            return [
                'start' => $lastMonth->startOfMonth()->format('Y-m-d'),
                'end' => $lastMonth->endOfMonth()->format('Y-m-d'),
                'label' => 'Last Month'
            ];
            
        case 'this_year':
            return [
                'start' => $now->startOfYear()->format('Y-m-d'),
                'end' => $now->endOfYear()->format('Y-m-d'),
                'label' => 'This Year'
            ];
            
        case 'custom':
            return [
                'start' => $startDate,
                'end' => $endDate,
                'label' => 'Custom Period'
            ];
            
        default:
            return [
                'start' => null,
                'end' => null,
                'label' => 'All Time'
            ];
    }
}

/**
 * Generate export filename
 */
private function getExportFilename($reportType, $period, $dateRange)
{
    $typeName = ucfirst($reportType);
    $date = date('Y-m-d');
    
    if ($period === 'custom' && $dateRange['start'] && $dateRange['end']) {
        return "{$typeName}_Report_{$dateRange['start']}_to_{$dateRange['end']}.xls";
    }
    
    return "{$typeName}_Report_{$period}_{$date}.xls";
}

/**
 * Get last column letter for Excel
 */
private function getLastColumn($count)
{
    $letters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
    return isset($letters[$count - 1]) ? $letters[$count - 1] : 'Z';
}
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

    /**
 * Export patients to Excel
 */


/**
 * Export hospitals to Excel
 */
/**
 * Export patients to CSV
 */
public function exportPatients(Request $request)
{
    try {
        // Start with all patients
        $query = User::where('role', 'patient');
        
        // Apply the same filters as the index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $patients = $query->orderBy('created_at', 'desc')->get();
        
        $fileName = 'patients_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($patients) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");
            
            // Add headers
            fputcsv($file, [
                'ID', 
                'Name', 
                'Email', 
                'Phone', 
                'Address', 
                'City', 
                'State', 
                'Pincode', 
                'Gender', 
                'Date of Birth', 
                'Status',
                'Registration Date'
            ]);
            
            // Add data rows
            foreach ($patients as $patient) {
                fputcsv($file, [
                    $patient->id,
                    $patient->name,
                    $patient->email,
                    $patient->phone,
                    $patient->address,
                    $patient->city,
                    $patient->state,
                    $patient->pincode ?? 'N/A',
                    $patient->gender ?? 'N/A',
                    $patient->dob ? date('Y-m-d', strtotime($patient->dob)) : 'N/A',
                    $patient->status ?? 'active',
                    $patient->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
        
    } catch (\Exception $e) {
        \Log::error('Error exporting patients: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Error exporting patients: ' . $e->getMessage());
    }
}

/**
 * Export hospitals to CSV
 */
public function exportHospitals(Request $request)
{
    try {
        // Start with all hospitals
        $query = Hospital::query();
        
        // Apply the same filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('hospital_name', 'like', '%' . $search . '%')
                  ->orWhere('license_number', 'like', '%' . $search . '%')
                  ->orWhere('contact_person', 'like', '%' . $search . '%')
                  ->orWhere('contact_phone', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $hospitals = $query->orderBy('created_at', 'desc')->get();
        
        $fileName = 'hospitals_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($hospitals) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");
            
            // Add headers
            fputcsv($file, [
                'ID', 
                'Hospital Name', 
                'License Number', 
                'Contact Person', 
                'Phone', 
                'Address', 
                'City', 
                'State', 
                'Pincode', 
                'Status',
                'Latitude',
                'Longitude',
                'Registration Date'
            ]);
            
            // Add data rows
            foreach ($hospitals as $hospital) {
                fputcsv($file, [
                    $hospital->id,
                    $hospital->hospital_name,
                    $hospital->license_number,
                    $hospital->contact_person,
                    $hospital->contact_phone,
                    $hospital->address,
                    $hospital->city,
                    $hospital->state,
                    $hospital->pincode,
                    $hospital->status,
                    $hospital->latitude ?? 'N/A',
                    $hospital->longitude ?? 'N/A',
                    $hospital->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
        
    } catch (\Exception $e) {
        \Log::error('Error exporting hospitals: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Error exporting hospitals: ' . $e->getMessage());
    }
}


/**
 * Store new hospital
 */
public function storeHospital(Request $request)
{
    try {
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
        ]);
        
        // Create hospital with approved status (since admin is creating)
        $hospital = Hospital::create([
            'hospital_name' => $validated['hospital_name'],
            'license_number' => $validated['license_number'],
            'contact_person' => $validated['contact_person'],
            'contact_phone' => $validated['contact_phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => 'approved',
        ]);
        
        return redirect()->route('admin.hospitals')->with('success', 'Hospital added successfully!');
        
    } catch (\Exception $e) {
        \Log::error('Error adding hospital: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error adding hospital: ' . $e->getMessage())->withInput();
    }
}

/**
 * Approve hospital
 */


/**
 * Reject hospital
 */


/**
 * Export hospitals with filters
 */

    // Add this method for generating reports



private function formatCsvRow($item, $type)
{
    return match ($type) {
        'patients' => [
            $item->id,
            $item->name,
            $item->email,
            $item->created_at->format('Y-m-d'),
        ],

        'hospitals' => [
            $item->id,
            $item->hospital_name,
            ucfirst($item->status),
            $item->created_at->format('Y-m-d'),
        ],

        'appointments' => [
            $item->id,
            optional($item->patient)->name,
            optional($item->hospital)->hospital_name,
            ucfirst($item->type),
            ucfirst($item->status),
            $item->appointment_date,
        ],
    };
}


/**
 * Get date range based on period
 */


/**
 * Patient Management
 */
public function patients(Request $request)
{
    try {
        // Start with all patients
        $query = User::where('role', 'patient');
        
        // Apply filters if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Order by latest first
        $query->orderBy('created_at', 'desc');
        
        // Get cities for filter dropdown
        $cities = User::where('role', 'patient')
            ->whereNotNull('city')
            ->distinct('city')
            ->orderBy('city')
            ->pluck('city');
        
        // Get states for filter dropdown
        $states = User::where('role', 'patient')
            ->whereNotNull('state')
            ->distinct('state')
            ->orderBy('state')
            ->pluck('state');
        
        // Paginate results
        $patients = $query->paginate(20)->withQueryString();
        
        return view('admin.patients.index', compact('patients', 'cities', 'states'));
        
    } catch (\Exception $e) {
        \Log::error('Error fetching patients: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading patients: ' . $e->getMessage());
    }
}
/**
 * Hospital Management
 */
public function hospitals(Request $request)
{
    try {
        // Start with all hospitals
        $query = Hospital::query();
        
        // Apply filters if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('hospital_name', 'like', '%' . $search . '%')
                  ->orWhere('license_number', 'like', '%' . $search . '%')
                  ->orWhere('contact_person', 'like', '%' . $search . '%')
                  ->orWhere('contact_phone', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Order by latest first
        $query->orderBy('created_at', 'desc');
        
        // Get cities for filter dropdown
        $cities = Hospital::whereNotNull('city')
            ->distinct('city')
            ->orderBy('city')
            ->pluck('city');
        
        // Get states for filter dropdown
        $states = Hospital::whereNotNull('state')
            ->distinct('state')
            ->orderBy('state')
            ->pluck('state');
        
        // Get statuses for filter dropdown
        $statuses = ['pending', 'approved', 'rejected'];
        
        // Paginate results
        $hospitals = $query->paginate(20)->withQueryString();
        
        return view('admin.hospitals.index', compact('hospitals', 'cities', 'states', 'statuses'));
        
    } catch (\Exception $e) {
        \Log::error('Error fetching hospitals: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading hospitals: ' . $e->getMessage());
    }
}


private function getDateRange($period)
{
    switch ($period) {
        case 'today':
            return [
                'start' => now()->startOfDay(),
                'end' => now()->endOfDay(),
                'label' => 'Today'
            ];
        case 'week':
            return [
                'start' => now()->startOfWeek(),
                'end' => now()->endOfWeek(),
                'label' => 'This Week'
            ];
        case 'month':
            return [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth(),
                'label' => 'This Month'
            ];
        case 'year':
            return [
                'start' => now()->startOfYear(),
                'end' => now()->endOfYear(),
                'label' => 'This Year'
            ];
        default:
            return [
                'start' => null,
                'end' => null,
                'label' => 'All Time'
            ];
    }
}

/**
 * Get report data based on type
 */
/**
 * Get report data based on type
 */
private function getReportData($type, $dateRange)
{
    try {
        switch ($type) {
            case 'patients':
                $query = User::where('role', 'patient');
                if ($dateRange['start']) {
                    $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
                }
                return $query->get();
                
            case 'hospitals':
                $query = Hospital::query();
                if ($dateRange['start']) {
                    $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
                }
                return $query->get();
                
            case 'appointments':
                $query = Appointment::with(['patient', 'hospital', 'vaccine']);
                if ($dateRange['start']) {
                    $query->whereBetween('appointment_date', [$dateRange['start']->toDateString(), $dateRange['end']->toDateString()]);
                }
                return $query->get();
                
            case 'tests':
                $query = TestResult::with(['patient', 'appointment' => function($q) {
                    $q->with(['hospital']);
                }]);
                if ($dateRange['start']) {
                    $query->whereBetween('test_date', [$dateRange['start']->toDateString(), $dateRange['end']->toDateString()]);
                }
                return $query->get();
                
            case 'vaccinations':
                // Fix: Properly load relationships to avoid null errors
                $query = VaccinationRecord::with([
                    'patient',
                    'appointment' => function($query) {
                        $query->with(['hospital']);
                    }
                ]);
                
                if ($dateRange['start']) {
                    $query->whereBetween('vaccination_date', [$dateRange['start']->toDateString(), $dateRange['end']->toDateString()]);
                }
                return $query->get();
                
            default:
                return [];
        }
    } catch (\Exception $e) {
        \Log::error('Error getting report data: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        return [];
    }
}

/**
 * Export report to Excel
 */
/**
 * Export report to Excel
 */
/**
 * Export report to Excel (For Laravel Excel v1.1.5)
 */
private function exportReportToExcel($type, $data)
{
    $fileName = $type . '_report_' . date('Y-m-d') . '.xls';
    
    // For Laravel Excel v1.1.5, use create() method instead of download()
    return Excel::create($fileName, function($excel) use ($type, $data) {
        
        // Set document properties
        $excel->setTitle(ucfirst($type) . ' Report')
              ->setCreator('COVID Management System')
              ->setCompany('COVID Admin')
              ->setDescription('Report generated from COVID Management System');
        
        // Create sheet with data
        $excel->sheet('Report', function($sheet) use ($type, $data) {
            
            // Add headers based on type
            $headers = $this->getExcelHeaders($type);
            $sheet->appendRow($headers);
            
            // Add data rows
            foreach ($data as $item) {
                $row = $this->formatExcelRow($item, $type);
                $sheet->appendRow($row);
            }
            
            // Style the header row
            $sheet->row(1, function($row) {
                $row->setBackground('#4CAF50')
                    ->setFontColor('#FFFFFF')
                    ->setFontWeight('bold');
            });
            
            // Auto-size columns
            $sheet->setAutoSize(true);
        });
        
    })->export('xls');
}

/**
 * Get headers for Excel based on report type
 */
private function getExcelHeaders($type)
{
    switch ($type) {
        case 'patients':
            return ['ID', 'Name', 'Email', 'Phone', 'Address', 'City', 'State', 'Pincode', 'Gender', 'Date of Birth', 'Registration Date'];
        case 'hospitals':
            return ['ID', 'Hospital Name', 'License Number', 'Contact Person', 'Phone', 'Address', 'City', 'State', 'Pincode', 'Status', 'Registration Date'];
        case 'appointments':
            return ['ID', 'Patient Name', 'Hospital Name', 'Type', 'Vaccine', 'Appointment Date', 'Appointment Time', 'Status', 'Reason', 'Booking Date'];
        case 'tests':
            return ['ID', 'Patient Name', 'Hospital Name', 'Result', 'Test Date', 'Tested By', 'Created Date'];
        case 'vaccinations':
            return ['ID', 'Patient Name', 'Hospital Name', 'Vaccine Name', 'Dose Number', 'Batch Number', 'Vaccination Date', 'Administered By', 'Notes', 'Record Date'];
        default:
            return [];
    }
}

/**
 * Format data row for Excel based on type
 */
private function formatExcelRow($item, $type)
{
    switch ($type) {
        case 'patients':
            return [
                $item->id,
                $item->name,
                $item->email,
                $item->phone,
                $item->address,
                $item->city,
                $item->state,
                $item->pincode ?? 'N/A',
                $item->gender ?? 'N/A',
                $item->dob ? date('Y-m-d', strtotime($item->dob)) : 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'hospitals':
            return [
                $item->id,
                $item->hospital_name,
                $item->license_number,
                $item->contact_person,
                $item->contact_phone,
                $item->address,
                $item->city,
                $item->state,
                $item->pincode ?? 'N/A',
                $item->status,
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'appointments':
            return [
                $item->id,
                optional($item->patient)->name ?? 'N/A',
                optional($item->hospital)->hospital_name ?? 'N/A',
                ucfirst($item->type),
                optional($item->vaccine)->name ?? 'N/A',
                $item->appointment_date,
                $item->appointment_time,
                ucfirst($item->status),
                $item->reason ?? 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'tests':
            return [
                $item->id,
                optional($item->patient)->name ?? 'N/A',
                optional(optional($item->appointment)->hospital)->hospital_name ?? 'N/A',
                ucfirst($item->result),
                $item->test_date,
                $item->tested_by,
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        case 'vaccinations':
            // Handle vaccination records safely
            $patientName = 'N/A';
            $hospitalName = 'N/A';
            
            // Try to get patient name
            if ($item->patient_id) {
                $patient = \App\Models\User::find($item->patient_id);
                $patientName = $patient ? $patient->name : 'N/A';
            }
            
            // Try to get hospital name
            if ($item->appointment_id) {
                $appointment = \App\Models\Appointment::find($item->appointment_id);
                if ($appointment && $appointment->hospital) {
                    $hospitalName = $appointment->hospital->hospital_name;
                }
            }
            
            return [
                $item->id,
                $patientName,
                $hospitalName,
                $item->vaccine_name,
                $item->dose_number,
                $item->batch_number,
                $item->vaccination_date,
                $item->administered_by,
                $item->notes ?? 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ];
            
        default:
            return [];
    }
}

/**
 * Export report to PDF
 */
private function exportReportToPdf($type, $data)
{
    $fileName = $type . '_report_' . date('Y-m-d') . '.pdf';
    
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', [
        'report_type' => $type,
        'report_data' => $data,
        'generated_at' => now(),
    ]);
    
    return $pdf->download($fileName);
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