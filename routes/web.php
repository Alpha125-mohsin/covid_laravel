<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;

// ================= PUBLIC ROUTES =================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register/{type?}', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Public Hospital Search
Route::get('/hospitals/search', [HospitalController::class, 'publicSearch'])->name('hospitals.search');
Route::get('/hospitals/{hospital}', [HospitalController::class, 'publicShow'])->name('hospitals.show');

// ================= AUTHENTICATED ROUTES =================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Common Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Change Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');
});

// ================= ADMIN ROUTES =================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('dashboard.stats');

    // Patient Management
    Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
    Route::get('/patients/{patient}', [AdminController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/{patient}/edit', [AdminController::class, 'patientEdit'])->name('patients.edit');
    Route::put('/patients/{patient}', [AdminController::class, 'patientUpdate'])->name('patients.update');
    Route::delete('/patients/{patient}', [AdminController::class, 'patientDestroy'])->name('patients.destroy');
    Route::post('/patients/{patient}/status', [AdminController::class, 'updatePatientStatus'])->name('patients.update-status');

    // Hospital Management
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{hospital}', [AdminController::class, 'hospitalDetails'])->name('hospitals.show');
    Route::get('/hospitals/{hospital}/edit', [AdminController::class, 'hospitalEdit'])->name('hospitals.edit');
    Route::put('/hospitals/{hospital}', [AdminController::class, 'updateHospital'])->name('hospitals.update');
    Route::post('/hospitals/{hospital}/approve', [AdminController::class, 'approveHospital'])->name('hospitals.approve');
    Route::post('/hospitals/{hospital}/reject', [AdminController::class, 'rejectHospital'])->name('hospitals.reject');
    Route::post('/hospitals/{hospital}/status', [AdminController::class, 'updateHospitalStatus'])->name('hospitals.update-status');

    // Vaccine Management
    Route::get('/vaccines', [AdminController::class, 'vaccines'])->name('vaccines');
    Route::get('/vaccines/create', [AdminController::class, 'createVaccine'])->name('vaccines.create');
    Route::post('/vaccines', [AdminController::class, 'storeVaccine'])->name('vaccines.store');
    Route::get('/vaccines/{vaccine}/edit', [AdminController::class, 'editVaccine'])->name('vaccines.edit');
    Route::put('/vaccines/{vaccine}', [AdminController::class, 'updateVaccine'])->name('vaccines.update');
    Route::delete('/vaccines/{vaccine}', [AdminController::class, 'destroyVaccine'])->name('vaccines.destroy');
    Route::post('/vaccines/{vaccine}/status', [AdminController::class, 'updateVaccineStatus'])->name('vaccines.update-status');

    // Appointments Management (Bookings)
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::get('/bookings', [AdminController::class, 'appointments'])->name('bookings'); // Add this alias
    Route::get('/appointments/pending', [AdminController::class, 'pendingAppointments'])->name('appointments.pending');
    Route::get('/appointments/approved', [AdminController::class, 'approvedAppointments'])->name('appointments.approved');
    Route::get('/appointments/rejected', [AdminController::class, 'rejectedAppointments'])->name('appointments.rejected');
    Route::get('/appointments/{appointment}', [AdminController::class, 'appointmentDetails'])->name('appointments.show');
    Route::post('/appointments/{appointment}/approve', [AdminController::class, 'approveAppointment'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [AdminController::class, 'rejectAppointment'])->name('appointments.reject');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/test-results', [AdminController::class, 'testResultsReport'])->name('reports.test-results');
    Route::get('/reports/vaccination', [AdminController::class, 'vaccinationReport'])->name('reports.vaccination');
    Route::get('/reports/export-test-results', [AdminController::class, 'exportTestResults'])->name('reports.export-test-results');
    Route::get('/reports/export-vaccination', [AdminController::class, 'exportVaccination'])->name('reports.export-vaccination');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');

    // Admin Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
});

// ================= HOSPITAL ROUTES =================
Route::prefix('hospital')->name('hospital.')->middleware(['auth', 'hospital'])->group(function () {
    // Dashboard - FIXED ROUTE
    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [HospitalController::class, 'profile'])->name('profile');
    Route::put('/profile', [HospitalController::class, 'updateProfile'])->name('profile.update');

    // Patient Management - FIXED ROUTES
    Route::get('/patients', [HospitalController::class, 'patients'])->name('patients');
    Route::get('/patients/{patient}', [HospitalController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/details/{id}', [HospitalController::class, 'patientDetailsById'])->name('patients.show.id');

    // Appointment Management - FIXED ROUTES
    Route::get('/appointments', [HospitalController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/pending', [HospitalController::class, 'pendingAppointments'])->name('appointments.pending');
    Route::get('/appointments/approved', [HospitalController::class, 'approvedAppointments'])->name('appointments.approved');
    Route::get('/appointments/today', [HospitalController::class, 'todayAppointments'])->name('appointments.today');
    Route::get('/appointments/{appointment}', [HospitalController::class, 'appointmentDetails'])->name('appointments.show');
    Route::get('/appointments/details/{id}', [HospitalController::class, 'appointmentDetailsById'])->name('appointments.show.id');
    Route::get('/test-results', [HospitalController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/{appointment}/create', [HospitalController::class, 'createTestResult'])->name('test-results.create');
    Route::post('/test-results/{appointment}/store', [HospitalController::class, 'storeTestResult'])->name('test-results.store');
    Route::get('/test-results/{testResult}/edit', [HospitalController::class, 'editTestResult'])->name('test-results.edit');
    Route::put('/test-results/{testResult}/update', [HospitalController::class, 'updateTestResult'])->name('test-results.update');
    Route::get('/test-results/{testResult}/download-certificate', [HospitalController::class, 'downloadTestCertificate'])->name('test-results.download-certificate');
    Route::get('/test-results/generate-report', [HospitalController::class, 'generateTestReport'])->name('test-results.generate-report');
    // Appointment Actions
    Route::post('/appointments/{appointment}/approve', [HospitalController::class, 'approveAppointment'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [HospitalController::class, 'rejectAppointment'])->name('appointments.reject');
    Route::post('/appointments/{appointment}/complete', [HospitalController::class, 'completeAppointment'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/status', [HospitalController::class, 'updateAppointmentStatus'])->name('appointments.update-status');

    // Test Results Management
    // Vaccination Management
    Route::get('/vaccinations', [HospitalController::class, 'vaccinations'])->name('vaccinations');
    Route::get('/vaccinations/{appointment}/update', [HospitalController::class, 'createVaccinationRecord'])->name('vaccinations.update.form');
    Route::post('/vaccinations/{appointment}/update', [HospitalController::class, 'storeVaccinationRecord'])->name('vaccinations.update');
    Route::get('/vaccination-records', [HospitalController::class, 'vaccinationRecords'])->name('vaccination-records');
    Route::get('/vaccination-records/generate-report', [HospitalController::class, 'generateVaccinationReport'])->name('vaccination-records.generate-report');
    // Vaccine Inventory Management
    Route::get('/vaccines', [HospitalController::class, 'vaccines'])->name('vaccines');
    Route::post('/vaccines/{vaccine}/attach', [HospitalController::class, 'attachVaccine'])->name('vaccines.attach');
    Route::post('/vaccines/{vaccine}/update-quantity', [HospitalController::class, 'updateVaccineQuantity'])->name('vaccines.update-quantity');
    Route::post('/vaccines/inventory', [HospitalController::class, 'updateVaccineInventory'])->name('vaccines.inventory');

    // Hospital Reports
    Route::get('/reports', [HospitalController::class, 'reports'])->name('reports');
    Route::get('/reports/appointments', [HospitalController::class, 'appointmentReport'])->name('reports.appointments');
    Route::get('/reports/vaccinations', [HospitalController::class, 'vaccinationReport'])->name('reports.vaccinations');
});
// ================= PATIENT ROUTES =================
Route::prefix('patient')->name('patient.')->middleware(['auth', 'patient'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    // Hospital Search & View
    Route::get('/hospitals/search', [PatientController::class, 'searchHospitals'])->name('hospitals.search');
    Route::get('/hospitals/{hospital}', [PatientController::class, 'showHospital'])->name('hospitals.show');

    // Appointment Management
    Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/upcoming', [PatientController::class, 'upcomingAppointments'])->name('appointments.upcoming');
    Route::get('/appointments/past', [PatientController::class, 'pastAppointments'])->name('appointments.past');
    Route::get('/appointments/create/{hospital}', [PatientController::class, 'createAppointment'])->name('appointments.create');
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [PatientController::class, 'showAppointment'])->name('appointments.show');
    Route::post('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');

    // Test Results
    Route::get('/test-results', [PatientController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/{testResult}', [PatientController::class, 'testResultDetails'])->name('test-results.show');
    Route::get('/test-results/{testResult}/download', [PatientController::class, 'downloadTestResult'])->name('test-results.download');

    // Vaccination Records
    Route::get('/vaccination-records', [PatientController::class, 'vaccinationRecords'])->name('vaccination-records');
    Route::get('/vaccination-records/{record}', [PatientController::class, 'vaccinationRecordDetails'])->name('vaccination-records.show');
    Route::get('/vaccination-records/{record}/download', [PatientController::class, 'downloadVaccinationCertificate'])->name('vaccination-records.download');

    // Profile Management
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [PatientController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');

    // Account Management
    Route::post('/account/delete', [PatientController::class, 'deleteAccount'])->name('account.delete');
});

// ================= FALLBACK ROUTE =================
Route::fallback(function () {
    return redirect()->route('home');
});
