<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

// Public welcome page
Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

// All authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard — role-aware view inside controller
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Analytics API
    Route::prefix('api/analytics')->group(function () {
        Route::get('/super-admin', [AnalyticsController::class, 'superAdmin'])->name('analytics.super-admin');
        Route::get('/hr', [AnalyticsController::class, 'hr'])->name('analytics.hr');
        Route::get('/employee', [AnalyticsController::class, 'employee'])->name('analytics.employee');
    });

    // Attendance — all roles (employees see own, HR sees all)
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create')
        ->middleware('role:admin,hr');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store')
        ->middleware('role:admin,hr');

    // Leaves — all roles can submit
    Route::resource('leaves', LeaveController::class)->only(['index', 'create', 'store']);
    Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve')
        ->middleware('role:admin,hr');
    Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject')
        ->middleware('role:admin,hr');

    // Payslips — employees see own only (enforced by policy in controller)
    Route::get('/payslips', [PayslipController::class, 'index'])->name('payslips.index');
    Route::get('/payslips/{payslip}', [PayslipController::class, 'show'])->name('payslips.show');
    Route::get('/payslips/{payslip}/pdf', [PayslipController::class, 'downloadPDF'])->name('payslips.pdf');

    // HR + Admin routes
    Route::middleware('role:admin,hr')->group(function () {

        // Employees CRUD
        Route::resource('employees', EmployeeController::class);

        // Payroll periods
        Route::resource('payroll', PayrollController::class)->except(['edit', 'update', 'destroy']);
        Route::post('/payroll/{payroll}/process', [PayrollController::class, 'process'])->name('payroll.process');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{period}/export', [ReportController::class, 'exportExcel'])->name('reports.export');
    });

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {

        // Departments
        Route::resource('departments', DepartmentController::class)->except(['show']);

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Audit logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');
    });
});

require __DIR__.'/settings.php';
