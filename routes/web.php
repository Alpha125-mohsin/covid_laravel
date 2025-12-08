<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register/{type?}', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // ✅ Patient Management - UPDATED with all CRUD routes
    Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
    Route::get('/patients/{id}', [AdminController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/{id}/edit', [AdminController::class, 'patientEdit'])->name('patients.edit'); // ✅ ADDED
    Route::put('/patients/{id}', [AdminController::class, 'patientUpdate'])->name('patients.update'); // ✅ ADDED
    Route::delete('/patients/{id}', [AdminController::class, 'patientDestroy'])->name('patients.destroy'); // ✅ ADDED
    Route::post('/patients/{id}/status', [AdminController::class, 'updatePatientStatus'])->name('patients.update-status');
    
    // Hospital Management
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{id}', [AdminController::class, 'hospitalDetails'])->name('hospitals.show');
    Route::post('/hospitals/{id}/status', [AdminController::class, 'updateHospitalStatus'])->name('hospitals.update-status');
    
    // Vaccine Management
    Route::get('/vaccines', [AdminController::class, 'vaccines'])->name('vaccines');
    Route::get('/vaccines/create', [AdminController::class, 'createVaccine'])->name('vaccines.create');
    Route::post('/vaccines', [AdminController::class, 'storeVaccine'])->name('vaccines.store');
    Route::post('/vaccines/{id}/status', [AdminController::class, 'updateVaccineStatus'])->name('vaccines.update-status');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');
    
    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
});

// Hospital Routes
Route::prefix('hospital')->name('hospital.')->group(function () {
    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');
    
    // Patient Management
    Route::get('/patients', [HospitalController::class, 'patients'])->name('patients');
    
    // Appointment Management
    Route::get('/appointments', [HospitalController::class, 'appointments'])->name('appointments');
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
});

// Patient Routes
Route::prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
    
    // Hospital Search
    Route::get('/hospitals/search', [PatientController::class, 'searchHospitals'])->name('hospitals.search');
    Route::get('/hospitals/{id}', [PatientController::class, 'hospitalDetails'])->name('hospitals.show');
    
    // Appointment Booking
    Route::post('/hospitals/{hospitalId}/book', [PatientController::class, 'bookAppointment'])->name('hospitals.book');
    
    // Appointment Management
    Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
    Route::post('/appointments/{id}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
    
    // Results
    Route::get('/test-results', [PatientController::class, 'testResults'])->name('test-results');
    Route::get('/vaccination-records', [PatientController::class, 'vaccinationRecords'])->name('vaccination-records');
    
    // Profile
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::post('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');
    
    // Account Deletion
    Route::post('/account/delete', [PatientController::class, 'deleteAccount'])->name('account.delete');
});