<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

// ================= PUBLIC ROUTES =================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register/{type?}', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN ROUTES =================
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Patient Management
    Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
    Route::get('/patients/{id}', [AdminController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/{id}/edit', [AdminController::class, 'patientEdit'])->name('patients.edit');
    Route::put('/patients/{id}', [AdminController::class, 'patientUpdate'])->name('patients.update');
    Route::delete('/patients/{id}', [AdminController::class, 'patientDestroy'])->name('patients.destroy');
    Route::post('/patients/{id}/status', [AdminController::class, 'updatePatientStatus'])->name('patients.update-status');

    // Hospital Management
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{id}', [AdminController::class, 'hospitalDetails'])->name('hospitals.show');
    Route::put('/hospitals/{id}', [AdminController::class, 'updateHospital'])->name('hospitals.update');
    Route::post('/hospitals/{id}/status', [AdminController::class, 'updateHospitalStatus'])->name('hospitals.update-status');

    // Vaccine Management
    Route::get('/vaccines', [AdminController::class, 'vaccines'])->name('vaccines');
    Route::get('/vaccines/create', [AdminController::class, 'createVaccine'])->name('vaccines.create');
    Route::post('/vaccines', [AdminController::class, 'storeVaccine'])->name('vaccines.store');
    Route::get('/vaccines/{id}/edit', [AdminController::class, 'editVaccine'])->name('vaccines.edit');
    Route::put('/vaccines/{id}', [AdminController::class, 'updateVaccine'])->name('vaccines.update');
    Route::delete('/vaccines/{id}', [AdminController::class, 'destroyVaccine'])->name('vaccines.destroy');
    Route::post('/vaccines/{id}/status', [AdminController::class, 'updateVaccineStatus'])->name('vaccines.update-status');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');

    // Bookings / Appointments
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');

    // Appointment Approval Routes
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/pending', [AdminController::class, 'pendingAppointments'])->name('pending');
        Route::get('/approved', [AdminController::class, 'approvedAppointments'])->name('approved');
        Route::get('/rejected', [AdminController::class, 'rejectedAppointments'])->name('rejected');
        Route::get('/{id}', [AdminController::class, 'appointmentDetails'])->name('show');
        Route::post('/{id}/approve', [AdminController::class, 'approveAppointment'])->name('approve');
        Route::post('/{id}/reject', [AdminController::class, 'rejectAppointment'])->name('reject');
    });

    // Admin Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Dashboard Stats
    Route::get('/dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('dashboard.stats');
});

// ================= HOSPITAL ROUTES =================
Route::prefix('hospital')->name('hospital.')->group(function () {

    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');

    // Hospital Profile
    Route::get('/profile', [HospitalController::class, 'profile'])->name('profile');
    Route::put('/profile', [HospitalController::class, 'updateProfile'])->name('profile.update');

    // Patient Management
    Route::get('/patients', [HospitalController::class, 'patients'])->name('patients');
    Route::get('/patients/{id}', [HospitalController::class, 'patientDetails'])->name('patients.show');

    // Appointment Management
    Route::get('/appointments', [HospitalController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/{id}', [HospitalController::class, 'appointmentDetails'])->name('appointments.show');
    Route::post('/appointments/{id}/status', [HospitalController::class, 'updateAppointmentStatus'])->name('appointments.update-status');

    // Test Results
    Route::get('/test-results', [HospitalController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/create/{appointmentId}', [HospitalController::class, 'createTestResult'])->name('test-results.create');
    Route::post('/test-results/{appointmentId}', [HospitalController::class, 'storeTestResult'])->name('test-results.store');

    // Vaccination Management
    Route::get('/vaccinations', [HospitalController::class, 'vaccinations'])->name('vaccinations');
    Route::get('/vaccinations/create/{appointmentId}', [HospitalController::class, 'createVaccinationRecord'])->name('vaccinations.create');
    Route::post('/vaccinations/{appointmentId}', [HospitalController::class, 'storeVaccinationRecord'])->name('vaccinations.store');

    // Vaccine Inventory
    Route::get('/vaccines', [HospitalController::class, 'vaccines'])->name('vaccines');
    Route::post('/vaccines/inventory', [HospitalController::class, 'updateVaccineInventory'])->name('vaccines.inventory');

    // Hospital Reports
    Route::get('/reports', [HospitalController::class, 'reports'])->name('reports');
});

// ================= PATIENT ROUTES =================
Route::prefix('patient')->name('patient.')->group(function () {

    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    // Hospital Search
    Route::get('/hospitals/search', [PatientController::class, 'searchHospitals'])->name('hospitals.search');
    Route::get('/hospitals/{id}', [PatientController::class, 'hospitalDetails'])->name('hospitals.show');

    // Appointment Booking
    Route::post('/hospitals/{hospitalId}/book', [PatientController::class, 'bookAppointment'])->name('hospitals.book');

    // Appointment Management
    Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/{id}', [PatientController::class, 'appointmentDetails'])->name('appointments.show');
    Route::post('/appointments/{id}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');

    // Results
    Route::get('/test-results', [PatientController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/{id}', [PatientController::class, 'testResultDetails'])->name('test-results.show');
    Route::get('/vaccination-records', [PatientController::class, 'vaccinationRecords'])->name('vaccination-records');
    Route::get('/vaccination-records/{id}', [PatientController::class, 'vaccinationRecordDetails'])->name('vaccination-records.show');

    // Profile
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [PatientController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');

    // Account Deletion
    Route::post('/account/delete', [PatientController::class, 'deleteAccount'])->name('account.delete');
});

// ================= COMMON ROUTES =================
Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');

Route::get('/notifications', [AuthController::class, 'notifications'])->name('notifications');
// Patient routes
Route::middleware(['auth', 'patient'])->prefix('patient')->name('patient.')->group(function () {
    // Hospital search
    Route::get('/hospitals/search', [HospitalController::class, 'search'])->name('hospitals.search');
    Route::get('/hospitals/{hospital}', [HospitalController::class, 'show'])->name('hospitals.show');

    // Appointments
    Route::get('/appointments/create/{hospital}', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});

// Hospital routes
Route::get('/patient/hospitals/search', [PatientController::class, 'searchHospitals'])->name('patient.hospitals.search');
Route::get('/patient/hospitals/{hospital}', [PatientController::class, 'hospitalDetails'])->name('patient.hospitals.show');

// Appointment booking routes
Route::get('/patient/appointments/create/{hospital}', [PatientController::class, 'showBookingForm'])->name('patient.appointments.create');
Route::post('/patient/hospitals/{hospital}/book-appointment', [PatientController::class, 'bookAppointment'])->name('patient.hospitals.book-appointment');

// Existing appointment routes (from your code)
Route::get('/patient/appointments', [PatientController::class, 'appointments'])->name('patient.appointments');
Route::get('/patient/appointments/{appointment}', [PatientController::class, 'appointmentDetails'])->name('patient.appointments.show');
Route::post('/patient/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('patient.appointments.cancel');
