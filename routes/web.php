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
    
    // Patient Export - ADD THIS IN THE ADMIN GROUP
    Route::get('/patients/export', [AdminController::class, 'exportPatients'])->name('patients.export');

    // Hospital Management
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{hospital}', [AdminController::class, 'hospitalDetails'])->name('hospitals.show');
    Route::get('/hospitals/{hospital}/edit', [AdminController::class, 'hospitalEdit'])->name('hospitals.edit');
    Route::put('/hospitals/{hospital}', [AdminController::class, 'updateHospital'])->name('hospitals.update');
    Route::post('/hospitals/{hospital}/approve', [AdminController::class, 'approveHospital'])->name('hospitals.approve');
    Route::post('/hospitals/{hospital}/reject', [AdminController::class, 'rejectHospital'])->name('hospitals.reject');
    Route::post('/hospitals/{hospital}/status', [AdminController::class, 'updateHospitalStatus'])->name('hospitals.update-status');
    
    // Hospital Export - ADD THIS IN THE ADMIN GROUP
    Route::get('/hospitals/export', [AdminController::class, 'exportHospitals'])->name('hospitals.export');
    
    // Store Hospital (for Add Hospital modal) - ADD THIS IN THE ADMIN GROUP
    Route::post('/hospitals/store', [AdminController::class, 'storeHospital'])->name('hospitals.store');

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
    // Dashboard
    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard-stats', [HospitalController::class, 'getDashboardStats'])->name('dashboard.stats');

    // Profile Management
    Route::get('/profile', [HospitalController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [HospitalController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [HospitalController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/update-password', [HospitalController::class, 'updatePassword'])->name('profile.update-password');

    // Patient Management
    Route::get('/patients', [HospitalController::class, 'patients'])->name('patients');
    Route::get('/patients/search', [HospitalController::class, 'searchPatients'])->name('patients.search');
    Route::get('/patients/{patient}', [HospitalController::class, 'patientDetails'])->name('patients.show');
    Route::get('/patients/details/{id}', [HospitalController::class, 'patientDetailsById'])->name('patients.show.id');
    Route::post('/patients/{patient}/request-test', [HospitalController::class, 'requestPatientTest'])->name('patients.request-test');
    Route::post('/patients/{patient}/request-vaccination', [HospitalController::class, 'requestPatientVaccination'])->name('patients.request-vaccination');
    Route::get('/patients/{patient}/reports', [HospitalController::class, 'patientReports'])->name('patients.reports');

    // Appointment Management
    Route::get('/appointments', [HospitalController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/search', [HospitalController::class, 'searchAppointments'])->name('appointments.search');
    Route::get('/appointments/pending', [HospitalController::class, 'pendingAppointments'])->name('appointments.pending');
    Route::get('/appointments/approved', [HospitalController::class, 'approvedAppointments'])->name('appointments.approved');
    Route::get('/appointments/rejected', [HospitalController::class, 'rejectedAppointments'])->name('appointments.rejected');
    Route::get('/appointments/completed', [HospitalController::class, 'completedAppointments'])->name('appointments.completed');
    Route::get('/appointments/today', [HospitalController::class, 'todayAppointments'])->name('appointments.today');
    Route::get('/appointments/{appointment}', [HospitalController::class, 'appointmentDetails'])->name('appointments.show');
    Route::get('/appointments/details/{id}', [HospitalController::class, 'appointmentDetailsById'])->name('appointments.show.id');
    
    // Appointment Actions
    Route::post('/appointments/{appointment}/approve', [HospitalController::class, 'approveAppointment'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [HospitalController::class, 'rejectAppointment'])->name('appointments.reject');
    Route::post('/appointments/{appointment}/complete', [HospitalController::class, 'completeAppointment'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/status', [HospitalController::class, 'updateAppointmentStatus'])->name('appointments.update-status');
    Route::post('/appointments/{appointment}/reschedule', [HospitalController::class, 'rescheduleAppointment'])->name('appointments.reschedule');

    // Test Results Management
    Route::get('/test-results', [HospitalController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/create/{appointment}', [HospitalController::class, 'createTestResult'])->name('test-results.create');
    Route::post('/test-results/{appointment}', [HospitalController::class, 'storeTestResult'])->name('test-results.store');
    Route::get('/test-results/{testResult}', [HospitalController::class, 'showTestResult'])->name('test-results.show');
    Route::get('/test-results/{testResult}/edit', [HospitalController::class, 'editTestResult'])->name('test-results.edit');
    Route::put('/test-results/{testResult}', [HospitalController::class, 'updateTestResult'])->name('test-results.update');
    Route::delete('/test-results/{testResult}', [HospitalController::class, 'destroyTestResult'])->name('test-results.destroy');
    Route::get('/test-results/{testResult}/download-certificate', [HospitalController::class, 'downloadTestCertificate'])->name('test-results.download-certificate');
    Route::get('/test-results/{testResult}/download-report', [HospitalController::class, 'downloadTestReport'])->name('test-results.download-report');
    Route::get('/test-results/export', [HospitalController::class, 'exportTestResults'])->name('test-results.export');
    
    // Test Results Reports - ADDING THE MISSING ROUTE HERE
    Route::get('/test-results/generate-report', [HospitalController::class, 'generateTestReport'])->name('test-results.generate-report'); // ADDED THIS LINE
    
    // Test Results Reports (Alternative naming)
    Route::get('/test-reports', [HospitalController::class, 'testReports'])->name('test-reports');
    Route::get('/test-reports/generate', [HospitalController::class, 'generateTestReport'])->name('test-reports.generate');
    Route::post('/test-reports/export', [HospitalController::class, 'exportTestReport'])->name('test-reports.export');

    // Vaccination Management
    Route::get('/vaccinations', [HospitalController::class, 'vaccinations'])->name('vaccinations');
    Route::get('/vaccinations/search', [HospitalController::class, 'searchVaccinations'])->name('vaccinations.search');
    Route::get('/vaccinations/create/{appointment}', [HospitalController::class, 'createVaccinationRecord'])->name('vaccinations.create');
    Route::post('/vaccinations/{appointment}', [HospitalController::class, 'storeVaccinationRecord'])->name('vaccinations.store');
    Route::get('/vaccinations/{vaccinationRecord}', [HospitalController::class, 'showVaccinationRecord'])->name('vaccinations.show');
    Route::get('/vaccinations/{vaccinationRecord}/edit', [HospitalController::class, 'editVaccinationRecord'])->name('vaccinations.edit');
    Route::put('/vaccinations/{vaccinationRecord}', [HospitalController::class, 'updateVaccinationRecord'])->name('vaccinations.update');
    Route::delete('/vaccinations/{vaccinationRecord}', [HospitalController::class, 'destroyVaccinationRecord'])->name('vaccinations.destroy');
    Route::get('/vaccinations/{vaccinationRecord}/download-certificate', [HospitalController::class, 'downloadVaccinationCertificate'])->name('vaccinations.download-certificate');
    Route::get('/vaccinations/export', [HospitalController::class, 'exportVaccinations'])->name('vaccinations.export');
    Route::get('/vaccinations/generate-sample', [HospitalController::class, 'generateVaccinationSample'])->name('vaccinations.generate-sample');
    
    // Vaccination Records & Reports
    Route::get('/vaccination-records', [HospitalController::class, 'vaccinationRecords'])->name('vaccination-records');
    Route::get('/vaccination-records/generate-report', [HospitalController::class, 'generateVaccinationReport'])->name('vaccination-records.generate-report');
    Route::post('/vaccination-records/export', [HospitalController::class, 'exportVaccinationRecords'])->name('vaccination-records.export');
    
    // Vaccination Status Updates
    Route::post('/vaccinations/{vaccinationRecord}/update-status', [HospitalController::class, 'updateVaccinationStatus'])->name('vaccinations.update-status');
    Route::post('/vaccinations/{appointment}/mark-administered', [HospitalController::class, 'markVaccinationAdministered'])->name('vaccinations.mark-administered');
    Route::post('/vaccinations/{appointment}/mark-skipped', [HospitalController::class, 'markVaccinationSkipped'])->name('vaccinations.mark-skipped');

    // Vaccine Inventory Management
    Route::get('/vaccines', [HospitalController::class, 'vaccines'])->name('vaccines');
    Route::get('/vaccines/inventory', [HospitalController::class, 'vaccineInventory'])->name('vaccines.inventory');
    Route::get('/vaccines/available', [HospitalController::class, 'availableVaccines'])->name('vaccines.available');
    Route::get('/vaccines/unavailable', [HospitalController::class, 'unavailableVaccines'])->name('vaccines.unavailable');
    Route::post('/vaccines/{vaccine}/attach', [HospitalController::class, 'attachVaccine'])->name('vaccines.attach');
    Route::post('/vaccines/{vaccine}/detach', [HospitalController::class, 'detachVaccine'])->name('vaccines.detach');
    Route::post('/vaccines/{vaccine}/update-quantity', [HospitalController::class, 'updateVaccineQuantity'])->name('vaccines.update-quantity');
    Route::post('/vaccines/inventory/update', [HospitalController::class, 'updateVaccineInventory'])->name('vaccines.inventory.update');
    Route::post('/vaccines/{vaccine}/toggle-availability', [HospitalController::class, 'toggleVaccineAvailability'])->name('vaccines.toggle-availability');

    // Hospital Reports
    Route::get('/reports', [HospitalController::class, 'reports'])->name('reports');
    Route::get('/reports/appointments', [HospitalController::class, 'appointmentReport'])->name('reports.appointments');
    Route::get('/reports/vaccinations', [HospitalController::class, 'vaccinationReport'])->name('reports.vaccinations');
    Route::get('/reports/test-results', [HospitalController::class, 'testResultReport'])->name('reports.test-results');
    Route::post('/reports/generate', [HospitalController::class, 'generateReport'])->name('reports.generate');
    Route::get('/reports/export-appointments', [HospitalController::class, 'exportAppointmentReport'])->name('reports.export-appointments');
    Route::get('/reports/export-vaccinations', [HospitalController::class, 'exportVaccinationReport'])->name('reports.export-vaccinations');
    Route::get('/reports/export-test-results', [HospitalController::class, 'exportTestResultReport'])->name('reports.export-test-results');

    // Hospital Settings
    Route::get('/settings', [HospitalController::class, 'settings'])->name('settings');
    Route::put('/settings/update', [HospitalController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/update-working-hours', [HospitalController::class, 'updateWorkingHours'])->name('settings.update-working-hours');
    Route::post('/settings/update-vaccination-schedule', [HospitalController::class, 'updateVaccinationSchedule'])->name('settings.update-vaccination-schedule');
    Route::post('/settings/update-testing-schedule', [HospitalController::class, 'updateTestingSchedule'])->name('settings.update-testing-schedule');

    // Notifications
    Route::get('/notifications', [HospitalController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', [HospitalController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{notification}/mark-read', [HospitalController::class, 'markNotificationAsRead'])->name('notifications.mark-read');
    Route::delete('/notifications/{notification}', [HospitalController::class, 'deleteNotification'])->name('notifications.delete');
});

// ================= PATIENT ROUTES =================
Route::prefix('patient')->name('patient.')->middleware(['auth', 'patient'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    // Hospital Search & View
    Route::get('/hospitals/search', [PatientController::class, 'searchHospitals'])->name('hospitals.search');
    Route::get('/hospitals/{hospital}', [PatientController::class, 'showHospital'])->name('hospitals.show');
    Route::get('/hospitals/{hospital}/availability', [PatientController::class, 'checkHospitalAvailability'])->name('hospitals.availability');
    Route::get('/hospitals/{hospital}/vaccines', [PatientController::class, 'getHospitalVaccines'])->name('hospitals.vaccines');

    // Appointment Management
    Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/upcoming', [PatientController::class, 'upcomingAppointments'])->name('appointments.upcoming');
    Route::get('/appointments/past', [PatientController::class, 'pastAppointments'])->name('appointments.past');
    Route::get('/appointments/create/{hospital}', [PatientController::class, 'createAppointment'])->name('appointments.create');
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [PatientController::class, 'showAppointment'])->name('appointments.show');
    Route::get('/appointments/{appointment}/edit', [PatientController::class, 'editAppointment'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [PatientController::class, 'updateAppointment'])->name('appointments.update');
    Route::post('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/reschedule', [PatientController::class, 'rescheduleAppointment'])->name('appointments.reschedule');

    // Test Results
    Route::get('/test-results', [PatientController::class, 'testResults'])->name('test-results');
    Route::get('/test-results/{testResult}', [PatientController::class, 'testResultDetails'])->name('test-results.show');
    Route::get('/test-results/{testResult}/download', [PatientController::class, 'downloadTestResult'])->name('test-results.download');
    Route::get('/test-results/{testResult}/download-certificate', [PatientController::class, 'downloadTestCertificate'])->name('test-results.download-certificate');

    // Vaccination Records
    Route::get('/vaccination-records', [PatientController::class, 'vaccinationRecords'])->name('vaccination-records');
    Route::get('/vaccination-records/{record}', [PatientController::class, 'vaccinationRecordDetails'])->name('vaccination-records.show');
    Route::get('/vaccination-records/{record}/download', [PatientController::class, 'downloadVaccinationCertificate'])->name('vaccination-records.download');
    Route::get('/vaccination-records/{record}/download-card', [PatientController::class, 'downloadVaccinationCard'])->name('vaccination-records.download-card');

    // Requests for Tests/Vaccinations
    Route::post('/hospitals/{hospital}/request-test', [PatientController::class, 'requestTest'])->name('hospitals.request-test');
    Route::post('/hospitals/{hospital}/request-vaccination', [PatientController::class, 'requestVaccination'])->name('hospitals.request-vaccination');
    Route::get('/requests', [PatientController::class, 'myRequests'])->name('requests');
    Route::get('/requests/pending', [PatientController::class, 'pendingRequests'])->name('requests.pending');
    Route::get('/requests/approved', [PatientController::class, 'approvedRequests'])->name('requests.approved');
    Route::get('/requests/rejected', [PatientController::class, 'rejectedRequests'])->name('requests.rejected');
    Route::post('/requests/{request}/cancel', [PatientController::class, 'cancelRequest'])->name('requests.cancel');

    // Profile Management
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [PatientController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/update-password', [PatientController::class, 'updatePassword'])->name('profile.update-password');

    // Account Management
    Route::post('/account/delete', [PatientController::class, 'deleteAccount'])->name('account.delete');

    // Notifications
    Route::get('/notifications', [PatientController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', [PatientController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{notification}/mark-read', [PatientController::class, 'markNotificationAsRead'])->name('notifications.mark-read');

    // Medical History
    Route::get('/medical-history', [PatientController::class, 'medicalHistory'])->name('medical-history');
    Route::get('/medical-history/export', [PatientController::class, 'exportMedicalHistory'])->name('medical-history.export');
});

// ================= PUBLIC HOSPITAL ROUTES (Move these to the BOTTOM) =================
// Important: These should come AFTER all specific routes
Route::get('/hospitals/search', [HospitalController::class, 'publicSearch'])->name('hospitals.search');
Route::get('/hospitals/{hospital}', [HospitalController::class, 'publicShow'])->name('hospitals.show')
    ->where('hospital', '^(?!export$).*$'); // This prevents "export" from being matched as a hospital ID

// ================= FALLBACK ROUTE =================
Route::fallback(function () {
    return redirect()->route('home');
});

// REMOVE THESE DUPLICATE ROUTES FROM THE BOTTOM:
// Route::get('/patients/export', [AdminController::class, 'exportPatients'])->name('admin.patients.export');
// Route::get('/hospitals/export', [AdminController::class, 'exportHospitals'])->name('admin.hospitals.export');
// Route::post('/hospitals/store', [AdminController::class, 'storeHospital'])->name('admin.hospitals.store');
// Route::post('/hospitals/{hospital}/approve', [AdminController::class, 'approveHospital'])->name('admin.hospitals.approve');
// Route::post('/hospitals/{hospital}/reject', [AdminController::class, 'rejectHospital'])->name('admin.hospitals.reject');
// Route::get('/hospitals/export', [AdminController::class, 'exportHospitals'])->name('admin.hospitals.export');
Route::get('/admin/appointments/pending', [AppointmentController::class, 'pending'])
    ->name('admin.appointments.pending');
