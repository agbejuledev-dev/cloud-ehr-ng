<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\StaffUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuditLogExportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\LaboratoryResultAttachmentController;
use App\Http\Controllers\LaboratoryResultController;
use App\Http\Controllers\LaboratoryTestController;
use App\Http\Controllers\MedicalHistoryController;
use App\Http\Controllers\NursingNoteController;
use App\Http\Controllers\PatientClinicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientPassportController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\SystemHealthController;
use App\Http\Controllers\VitalSignController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:3,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.store');
});

Route::middleware(['auth', 'account.active'])->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/change-password', [PasswordChangeController::class, 'edit'])
        ->name('password.change.edit');
    Route::put('/change-password', [PasswordChangeController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('password.change.update');

    Route::middleware('password.changed')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::get('/search', GlobalSearchController::class)
            ->middleware('throttle:60,1')
            ->name('search.index');

        Route::get('/reports', ReportController::class)
            ->middleware('permission:reports.view')
            ->name('reports.index');
        Route::get('/reports/export/{report}', ReportExportController::class)
            ->middleware(['permission:reports.export', 'throttle:10,1'])
            ->name('reports.export');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->middleware(['permission:audit_logs.view', 'throttle:60,1'])
            ->name('audit-logs.index');
        Route::get('/audit-logs/export', AuditLogExportController::class)
            ->middleware(['permission:audit_logs.export', 'throttle:10,1'])
            ->name('audit-logs.export');
        Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])
            ->middleware('permission:audit_logs.view')
            ->name('audit-logs.show');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->middleware('permission:profile.update')
            ->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->middleware('permission:profile.update')
            ->name('profile.update');

        Route::prefix('administration/staff')->name('admin.staff.')->group(function (): void {
            Route::get('/', [StaffUserController::class, 'index'])
                ->middleware('permission:users.view')
                ->name('index');
            Route::get('/create', [StaffUserController::class, 'create'])
                ->middleware('permission:users.create')
                ->name('create');
            Route::post('/', [StaffUserController::class, 'store'])
                ->middleware(['permission:users.create', 'throttle:10,1'])
                ->name('store');
            Route::get('/{staffUser}', [StaffUserController::class, 'show'])
                ->middleware('permission:users.view')
                ->name('show');
            Route::get('/{staffUser}/edit', [StaffUserController::class, 'edit'])
                ->middleware('permission:users.update')
                ->name('edit');
            Route::put('/{staffUser}', [StaffUserController::class, 'update'])
                ->middleware(['permission:users.update', 'throttle:20,1'])
                ->name('update');
            Route::patch('/{staffUser}/deactivate', [StaffUserController::class, 'deactivate'])
                ->middleware(['permission:users.deactivate', 'throttle:10,1'])
                ->name('deactivate');
            Route::patch('/{staffUser}/reactivate', [StaffUserController::class, 'reactivate'])
                ->middleware(['permission:users.deactivate', 'throttle:10,1'])
                ->name('reactivate');
            Route::patch('/{staffUser}/reset-password', [StaffUserController::class, 'resetPassword'])
                ->middleware(['permission:users.update', 'throttle:5,1'])
                ->name('reset-password');
        });
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
        Route::patch('/appointments/{appointment}/check-in', [AppointmentController::class, 'checkIn'])->name('appointments.check-in');
        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

        Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');

        Route::get('/laboratory', [LaboratoryTestController::class, 'index'])->name('laboratory.index');
        Route::get('/laboratory/{laboratoryTest}', [LaboratoryTestController::class, 'show'])->name('laboratory.show');
        Route::get('/laboratory/{laboratoryTest}/edit', [LaboratoryTestController::class, 'edit'])->name('laboratory.edit');
        Route::put('/laboratory/{laboratoryTest}', [LaboratoryTestController::class, 'update'])->name('laboratory.update');
        Route::patch('/laboratory/{laboratoryTest}/collect-sample', [LaboratoryTestController::class, 'collectSample'])->name('laboratory.collect-sample');
        Route::patch('/laboratory/{laboratoryTest}/begin-processing', [LaboratoryTestController::class, 'beginProcessing'])->name('laboratory.begin-processing');
        Route::patch('/laboratory/{laboratoryTest}/cancel', [LaboratoryTestController::class, 'cancel'])->name('laboratory.cancel');
        Route::post('/laboratory/{laboratoryTest}/result', [LaboratoryResultController::class, 'store'])->name('laboratory.results.store');
        Route::patch('/laboratory/{laboratoryTest}/result/{laboratoryResult}/verify', [LaboratoryResultController::class, 'verify'])->name('laboratory.results.verify');
        Route::get('/laboratory-results/{laboratoryResult}/attachment', LaboratoryResultAttachmentController::class)
            ->middleware('throttle:60,1')
            ->name('laboratory.results.attachment');

        Route::get('/pharmacy/drugs', [DrugController::class, 'index'])->name('drugs.index');
        Route::get('/pharmacy/drugs/create', [DrugController::class, 'create'])->name('drugs.create');
        Route::post('/pharmacy/drugs', [DrugController::class, 'store'])->name('drugs.store');
        Route::get('/pharmacy/drugs/{drug}', [DrugController::class, 'show'])->name('drugs.show');
        Route::get('/pharmacy/drugs/{drug}/edit', [DrugController::class, 'edit'])->name('drugs.edit');
        Route::put('/pharmacy/drugs/{drug}', [DrugController::class, 'update'])->name('drugs.update');

        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');

        Route::get('/patients/{patient}/clinical-records', PatientClinicalRecordController::class)
            ->name('patients.clinical-records.index');
        Route::post('/patients/{patient}/medical-histories', [MedicalHistoryController::class, 'store'])
            ->name('patients.medical-histories.store');
        Route::put('/patients/{patient}/medical-histories/{medicalHistory}', [MedicalHistoryController::class, 'update'])
            ->name('patients.medical-histories.update');
        Route::post('/patients/{patient}/vital-signs', [VitalSignController::class, 'store'])
            ->name('patients.vital-signs.store');
        Route::put('/patients/{patient}/vital-signs/{vitalSign}', [VitalSignController::class, 'update'])
            ->name('patients.vital-signs.update');
        Route::post('/patients/{patient}/nursing-notes', [NursingNoteController::class, 'store'])
            ->name('patients.nursing-notes.store');
        Route::put('/patients/{patient}/nursing-notes/{nursingNote}', [NursingNoteController::class, 'update'])
            ->name('patients.nursing-notes.update');

        Route::get('/patients/{patient}/consultations/create', [ConsultationController::class, 'create'])
            ->name('patients.consultations.create');
        Route::post('/patients/{patient}/consultations', [ConsultationController::class, 'store'])
            ->name('patients.consultations.store');
        Route::get('/patients/{patient}/consultations/{consultation}', [ConsultationController::class, 'show'])
            ->name('patients.consultations.show');
        Route::get('/patients/{patient}/consultations/{consultation}/edit', [ConsultationController::class, 'edit'])
            ->name('patients.consultations.edit');
        Route::put('/patients/{patient}/consultations/{consultation}', [ConsultationController::class, 'update'])
            ->name('patients.consultations.update');
        Route::patch('/patients/{patient}/consultations/{consultation}/sign', [ConsultationController::class, 'sign'])
            ->name('patients.consultations.sign');

        Route::get('/patients/{patient}/consultations/{consultation}/diagnoses/create', [DiagnosisController::class, 'create'])
            ->name('patients.consultations.diagnoses.create');
        Route::post('/patients/{patient}/consultations/{consultation}/diagnoses', [DiagnosisController::class, 'store'])
            ->name('patients.consultations.diagnoses.store');
        Route::get('/patients/{patient}/diagnoses/{diagnosis}', [DiagnosisController::class, 'show'])
            ->name('patients.diagnoses.show');
        Route::get('/patients/{patient}/diagnoses/{diagnosis}/edit', [DiagnosisController::class, 'edit'])
            ->name('patients.diagnoses.edit');
        Route::put('/patients/{patient}/diagnoses/{diagnosis}', [DiagnosisController::class, 'update'])
            ->name('patients.diagnoses.update');

        Route::get('/patients/{patient}/consultations/{consultation}/laboratory-tests/create', [LaboratoryTestController::class, 'create'])
            ->name('patients.consultations.laboratory-tests.create');
        Route::post('/patients/{patient}/consultations/{consultation}/laboratory-tests', [LaboratoryTestController::class, 'store'])
            ->name('patients.consultations.laboratory-tests.store');

        Route::get('/patients/{patient}/consultations/{consultation}/prescriptions/create', [PrescriptionController::class, 'create'])
            ->name('patients.consultations.prescriptions.create');
        Route::post('/patients/{patient}/consultations/{consultation}/prescriptions', [PrescriptionController::class, 'store'])
            ->name('patients.consultations.prescriptions.store');
        Route::get('/patients/{patient}/prescriptions/{prescription}', [PrescriptionController::class, 'show'])
            ->name('patients.prescriptions.show');
        Route::get('/patients/{patient}/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])
            ->name('patients.prescriptions.edit');
        Route::put('/patients/{patient}/prescriptions/{prescription}', [PrescriptionController::class, 'update'])
            ->name('patients.prescriptions.update');
        Route::patch('/patients/{patient}/prescriptions/{prescription}/dispense', [PrescriptionController::class, 'dispense'])
            ->name('patients.prescriptions.dispense');

        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
        Route::get('/patients/{patient}/passport', PatientPassportController::class)
            ->middleware('throttle:60,1')
            ->name('patients.passport');

        Route::get('/health', SystemHealthController::class)
            ->middleware(['role:administrator', 'throttle:30,1'])
            ->name('health');
    });
});
