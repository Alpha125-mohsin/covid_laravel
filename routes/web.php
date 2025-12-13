<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES (GUEST ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register/{type?}', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (ALL ROLES)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Change Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('dashboard.stats');

    /*
    |--------------------------------------------------------------------------
    | PATIENT MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/patients/export', [AdminController::class, 'exportPatients'])->name('patients.export');

    Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
    Route::get('/patients/{patient}', [AdminController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/{patient}/edit', [AdminController::class, 'patientEdit'])->name('patients.edit');
    Route::put('/patients/{patient}', [AdminController::class, 'patientUpdate'])->name('patients.update');
    Route::delete('/patients/{patient}', [AdminController::class, 'patientDestroy'])->name('patients.destroy');
    Route::post('/patients/{patient}/status', [AdminController::class, 'updatePatientStatus'])->name('patients.update-status');

    /*
    |--------------------------------------------------------------------------
    | HOSPITAL MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/hospitals/export', [AdminController::class, 'exportHospitals'])->name('hospitals.export');
    Route::post('/hospitals/store', [AdminController::class, 'storeHospital'])->name('hospitals.store');

    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{hospital}', [AdminController::class, 'hospitalDetails'])->name('hospitals.show');
    Route::get('/hospitals/{hospital}/edit', [AdminController::class, 'hospitalEdit'])->name('hospitals.edit');
    Route::put('/hospitals/{hospital}', [AdminController::class, 'updateHospital'])->name('hospitals.update');
    Route::post('/hospitals/{hospital}/approve', [AdminController::class, 'approveHospital'])->name('hospitals.approve');
    Route::post('/hospitals/{hospital}/reject', [AdminController::class, 'rejectHospital'])->name('hospitals.reject');
    Route::post('/hospitals/{hospital}/status', [AdminController::class, 'updateHospitalStatus'])->name('hospitals.update-status');

    /*
    |--------------------------------------------------------------------------
    | VACCINE MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/vaccines', [AdminController::class, 'vaccines'])->name('vaccines');
    Route::get('/vaccines/create', [AdminController::class, 'createVaccine'])->name('vaccines.create');
    Route::post('/vaccines', [AdminController::class, 'storeVaccine'])->name('vaccines.store');
    Route::get('/vaccines/{vaccine}/edit', [AdminController::class, 'editVaccine'])->name('vaccines.edit');
    Route::put('/vaccines/{vaccine}', [AdminController::class, 'updateVaccine'])->name('vaccines.update');
    Route::delete('/vaccines/{vaccine}', [AdminController::class, 'destroyVaccine'])->name('vaccines.destroy');
    Route::post('/vaccines/{vaccine}/status', [AdminController::class, 'updateVaccineStatus'])->name('vaccines.update-status');

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS / BOOKINGS
    |--------------------------------------------------------------------------
    */
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::get('/bookings', [AdminController::class, 'appointments'])->name('bookings');

    Route::get('/appointments/pending', [AdminController::class, 'pendingAppointments'])->name('appointments.pending');
    Route::get('/appointments/approved', [AdminController::class, 'approvedAppointments'])->name('appointments.approved');
    Route::get('/appointments/rejected', [AdminController::class, 'rejectedAppointments'])->name('appointments.rejected');

    Route::get('/appointments/{appointment}', [AdminController::class, 'appointmentDetails'])->name('appointments.show');
    Route::post('/appointments/{appointment}/approve', [AdminController::class, 'approveAppointment'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [AdminController::class, 'rejectAppointment'])->name('appointments.reject');

    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/test-results', [AdminController::class, 'testResultsReport'])->name('reports.test-results');
    Route::get('/reports/vaccination', [AdminController::class, 'vaccinationReport'])->name('reports.vaccination');

    Route::get('/reports/export-test-results', [AdminController::class, 'exportTestResults'])->name('reports.export-test-results');
    Route::get('/reports/export-vaccination', [AdminController::class, 'exportVaccination'])->name('reports.export-vaccination');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');

    /*
    |--------------------------------------------------------------------------
    | ADMIN PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| HOSPITAL ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('hospital')
    ->name('hospital.')
    ->middleware(['auth', 'hospital'])
    ->group(function () {
        // keep existing hospital routes
    });

/*
|--------------------------------------------------------------------------
| PATIENT ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('patient')
    ->name('patient.')
    ->middleware(['auth', 'patient'])
    ->group(function () {
        // keep existing patient routes
    });

/*
|--------------------------------------------------------------------------
| PUBLIC HOSPITAL ROUTES (MUST BE LAST)
|--------------------------------------------------------------------------
*/
Route::get('/hospitals/search', [HospitalController::class, 'publicSearch'])->name('hospitals.search');
Route::get('/hospitals/{hospital}', [HospitalController::class, 'publicShow'])->name('hospitals.show');

/*
|--------------------------------------------------------------------------
| FALLBACK ROUTE
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('home');
});
