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
use Barryvdh\DomPDF\Facade\Pdf;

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

        $recentAppointments = Appointment::with(['patient', 'hospital'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments'));
    }

    // Patient Management
    public function patients()
    {
        $patients = User::where('role', 'patient')->paginate(10);
        return view('admin.patients.index', compact('patients'));
    }

    public function patientDetails($id)
    {
        $patient = User::with(['appointments' => function($query) {
            $query->with(['hospital', 'testResult', 'vaccinationRecord']);
        }])->findOrFail($id);

        return view('admin.patients.show', compact('patient'));
    }

    // Hospital Management
    public function hospitals()
    {
        $hospitals = Hospital::with('user')->paginate(10);
        return view('admin.hospitals.index', compact('hospitals'));
    }

    public function updateHospitalStatus(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->status = $request->status;
        $hospital->save();

        return redirect()->back()->with('success', 'Hospital status updated successfully.');
    }

    public function hospitalDetails($id)
    {
        $hospital = Hospital::with(['user', 'vaccines', 'appointments'])->findOrFail($id);
        return view('admin.hospitals.show', compact('hospital'));
    }

    // Vaccine Management
    public function vaccines()
    {
        $vaccines = Vaccine::paginate(10);
        return view('admin.vaccines.index', compact('vaccines'));
    }

    public function createVaccine()
    {
        return view('admin.vaccines.create');
    }

    public function storeVaccine(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'total_doses' => 'required|integer|min:1',
            'available_doses' => 'required|integer|min:0'
        ]);

        Vaccine::create($request->all());

        return redirect()->route('admin.vaccines')->with('success', 'Vaccine added successfully.');
    }

    public function updateVaccineStatus(Request $request, $id)
    {
        $vaccine = Vaccine::findOrFail($id);
        $vaccine->status = $request->status;
        $vaccine->save();

        return redirect()->back()->with('success', 'Vaccine status updated successfully.');
    }

    // Reports
    public function reports()
    {
        return view('admin.reports.index');
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:test,vaccination',
            'period' => 'required|in:today,week,month,custom'
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($request->period === 'today') {
            $startDate = today();
            $endDate = today();
        } elseif ($request->period === 'week') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($request->period === 'month') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        }

        if ($request->report_type === 'test') {
            $data = TestResult::with(['appointment.patient', 'appointment.hospital'])
                ->whereBetween('test_date', [$startDate, $endDate])
                ->get();
        } else {
            $data = VaccinationRecord::with(['appointment.patient', 'appointment.hospital', 'appointment.vaccine'])
                ->whereBetween('vaccination_date', [$startDate, $endDate])
                ->get();
        }

        if ($request->has('export') && $request->export === 'excel') {
            return $this->exportToExcel($data, $request->report_type, $startDate, $endDate);
        }

        return view('admin.reports.result', compact('data', 'startDate', 'endDate'));
    }

    private function exportToExcel($data, $type, $startDate, $endDate)
    {
        $filename = $type . '_report_' . $startDate . '_to_' . $endDate . '.xls';
        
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

    private function formatRow($row, $type)
    {
        if ($type === 'test') {
            return [
                'Patient Name' => $row->appointment->patient->name ?? 'N/A',
                'Hospital' => $row->appointment->hospital->hospital_name ?? 'N/A',
                'Test Date' => $row->test_date,
                'Result' => $row->result,
                'Tested By' => $row->tested_by
            ];
        } else {
            return [
                'Patient Name' => $row->appointment->patient->name ?? 'N/A',
                'Hospital' => $row->appointment->hospital->hospital_name ?? 'N/A',
                'Vaccine' => $row->appointment->vaccine->name ?? 'N/A',
                'Dose Number' => $row->dose_number,
                'Vaccination Date' => $row->vaccination_date,
                'Batch Number' => $row->batch_number
            ];
        }
    }

    // Booking Details
    public function bookings()
    {
        $appointments = Appointment::with(['patient', 'hospital', 'vaccine'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(20);

        return view('admin.bookings.index', compact('appointments'));
    }
}