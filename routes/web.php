<?php

use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Doctor\ConsultationController;
use App\Http\Controllers\Hospitalization\AdmissionController;
use App\Http\Controllers\Hospitalization\RoomController;
use App\Http\Controllers\Pharmacy\PharmacyController;
use App\Http\Controllers\Portal\PatientPortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reception\AppointmentController;
use App\Http\Controllers\Reception\OpdVisitController;
use App\Http\Controllers\Reception\PatientController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\Saas\SaasAdminController;
use App\Http\Controllers\Staff\StaffLeaveController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\DepartmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // SaaS Super Admin Landlord Routes
    Route::prefix('saas-admin')->name('saas.admin.')->group(function () {
        Route::get('/', [SaasAdminController::class, 'index'])->name('index');
        Route::get('/create', [SaasAdminController::class, 'create'])->name('create');
        Route::post('/', [SaasAdminController::class, 'store'])->name('store');
        Route::get('/{tenant}/edit', [SaasAdminController::class, 'edit'])->name('edit');
        Route::put('/{tenant}', [SaasAdminController::class, 'update'])->name('update');
        Route::post('/{tenant}/status', [SaasAdminController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{tenant}/switch', [SaasAdminController::class, 'switchTenant'])->name('switch');
        Route::get('/exit-tenant', [SaasAdminController::class, 'exitTenantContext'])->name('exit-tenant');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Audit Logs, Staff, Departments & System Settings
    Route::get('/admin/settings', [SystemSettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [SystemSettingController::class, 'update'])->name('admin.settings.update');
    Route::resource('admin/departments', DepartmentController::class)->names('admin.departments');
    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs');
    Route::get('/admin/payroll', [PayrollController::class, 'index'])->name('admin.payroll.index');
    Route::post('/admin/payroll/user/{user}', [PayrollController::class, 'updateStructure'])->name('admin.payroll.update-structure');
    Route::post('/admin/payroll/generate-bulk', [PayrollController::class, 'generateBulkPayroll'])->name('admin.payroll.generate-bulk');
    Route::patch('/admin/payroll/{payslip}/pay', [PayrollController::class, 'markPaid'])->name('admin.payroll.mark-paid');
    Route::get('/admin/payroll/{payslip}/pdf', [PayrollController::class, 'downloadPayslipPdf'])->name('admin.payroll.download-pdf');
    Route::resource('users', UserController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Patient Management
    Route::resource('patients', PatientController::class);

    // 2. OPD Module
    Route::get('/opd', [OpdVisitController::class, 'index'])->name('opd.index');
    Route::get('/opd/create', [OpdVisitController::class, 'create'])->name('opd.create');
    Route::post('/opd', [OpdVisitController::class, 'store'])->name('opd.store');

    // 3. Appointments & Slot Engine
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::post('/appointments/fetch-slots', [AppointmentController::class, 'fetchSlots'])->name('appointments.fetch-slots');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    Route::patch('/appointments/{appointment}/timing', [AppointmentController::class, 'updateTiming'])->name('appointments.update-timing');

    // 4. Doctor Module
    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/consultations/{visit}/room', [ConsultationController::class, 'consult'])->name('consultations.room');
        Route::post('/consultations/{visit}/prescription', [ConsultationController::class, 'storePrescription'])->name('consultations.prescription');
        Route::get('/prescriptions/{prescription}/pdf', [ConsultationController::class, 'downloadPdf'])->name('prescriptions.pdf');
    });

    // 5. Pharmacy Module
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        Route::get('/stock', [PharmacyController::class, 'stockIndex'])->name('stock.index');
        Route::post('/stock/import', [PharmacyController::class, 'importExcel'])->name('stock.import');
        Route::get('/stock/import-sample', [PharmacyController::class, 'downloadSampleTemplate'])->name('stock.import-sample');
        Route::get('/stock/export', [PharmacyController::class, 'exportStock'])->name('stock.export');
        Route::get('/pending-prescriptions', [PharmacyController::class, 'pendingPrescriptions'])->name('pending-prescriptions');
        Route::post('/dispense/{prescription}', [PharmacyController::class, 'dispensePrescription'])->name('dispense');
    });

    // 6. Hospitalization (IPD) Module
    Route::prefix('hospitalization')->group(function () {
        Route::get('/rooms-grid', [AdmissionController::class, 'roomsGrid'])->name('rooms.grid');
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::post('/rooms', [RoomController::class, 'storeRoom'])->name('rooms.store');
        Route::put('/rooms/{room}', [RoomController::class, 'updateRoom'])->name('rooms.update');
        Route::post('/room-types', [RoomController::class, 'storeRoomType'])->name('room-types.store');
        Route::put('/room-types/{roomType}', [RoomController::class, 'updateRoomType'])->name('room-types.update');
        
        Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index');
        Route::get('/admissions/create', [AdmissionController::class, 'create'])->name('admissions.create');
        Route::post('/admissions', [AdmissionController::class, 'store'])->name('admissions.store');
        Route::get('/admissions/{admission}', [AdmissionController::class, 'show'])->name('admissions.show');
        Route::post('/admissions/{admission}/transfer', [AdmissionController::class, 'transferRoom'])->name('admissions.transfer-room');
        Route::post('/admissions/{admission}/vitals', [AdmissionController::class, 'storeVitals'])->name('admissions.vitals');
        Route::post('/admissions/{admission}/discharge', [AdmissionController::class, 'discharge'])->name('admissions.discharge');
        Route::get('/admissions/{admission}/pdf', [AdmissionController::class, 'downloadPdf'])->name('admissions.pdf');
    });

    // 7. Billing & Invoices
    Route::prefix('billing')->name('billing.')->group(function () {
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{invoice}/payment', [InvoiceController::class, 'recordPayment'])->name('invoices.payment');
        Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    });

    // 8. Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/opd', [ReportController::class, 'opd'])->name('opd');
        Route::get('/pharmacy', [ReportController::class, 'pharmacy'])->name('pharmacy');
    });

    // 9. Patient Self-Service Portal
    Route::prefix('portal')->name('portal.')->group(function () {
        Route::get('/dashboard', [PatientPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/book-appointment', [PatientPortalController::class, 'bookAppointmentForm'])->name('book-appointment');
        Route::post('/book-appointment', [PatientPortalController::class, 'storeAppointment'])->name('store-appointment');
    });

    // 10. Staff Leaves
    Route::get('/staff/leaves', [StaffLeaveController::class, 'index'])->name('staff.leaves.index');
    Route::post('/staff/leaves', [StaffLeaveController::class, 'store'])->name('staff.leaves.store');
    Route::patch('/staff/leaves/{id}/status', [StaffLeaveController::class, 'updateStatus'])->name('staff.leaves.status');
});

require __DIR__.'/auth.php';
