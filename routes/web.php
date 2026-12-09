<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteExpenseController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\LeaveController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (Login, Register, Logout)
Auth::routes();

// Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // --- Site Management Routes ---
    Route::get('/view-site', [SiteController::class, 'viewSite'])->name('site.view');
    Route::get('/create-site', [SiteController::class, 'index'])->name('site.create');
    Route::post('/store_site', [SiteController::class, 'store'])->name('site.store');
    Route::get('/site-details/{id}', [SiteController::class, 'show'])->name('site.show');
    Route::post('/site/{id}/tasks', [SiteController::class, 'storeTask'])->name('site.tasks.store');
    Route::post('/site-tasks/{taskId}/status', [SiteController::class, 'updateTaskStatus'])->name('site.tasks.status');

    // ---  Expenses Routes ---
    Route::get('/expenses', [SiteExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [SiteExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses/store', [SiteExpenseController::class, 'store'])->name('expenses.store');

    // ---  Employee Management Routes ---
    Route::get('/employe', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('/create-employee', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('/store-employee', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('/employee/success/{id}', [EmployeeController::class, 'success'])->name('employee.success');

     //--user management routes --//
    Route::get('/view_user', [Usercontroller::class, 'index'])->name('users.index');
    Route::get('/create_user', [Usercontroller::class, 'create'])->name('users.create');
    Route::post('/store_user', [Usercontroller::class, 'store'])->name('users.store');
    Route::delete('/delete_user/{id}', [Usercontroller::class, 'destroy'])->name('users.destroy');

    //--Attendence controller routes --//
    Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/scan', [App\Http\Controllers\AttendanceController::class, 'scan'])->name('attendance.scan');

    // --- Daily Progress Routes ---
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::get('/progress/create', [ProgressController::class, 'create'])->name('progress.create');
    Route::post('/progress', [ProgressController::class, 'store'])->name('progress.store');

    // --- Leave Management Routes ---
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::post('/leaves/{id}/status', [LeaveController::class, 'updateStatus'])->name('leaves.status');

        //--Attendance controller routes --//
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scanner', [AttendanceController::class, 'scanner'])->name('attendance.scanner');
    Route::post('/attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');

    // --- Payroll & Paysheet Routes ---
    Route::get('/payroll', [App\Http\Controllers\PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/generate', [App\Http\Controllers\PayrollController::class, 'generate'])->name('payroll.generate');
    Route::get('/payroll/{id}/paysheet', [App\Http\Controllers\PayrollController::class, 'paysheet'])->name('payroll.paysheet');
    Route::patch('/payroll/{id}/pay', [App\Http\Controllers\PayrollController::class, 'markAsPaid'])->name('payroll.pay');

    // --- Reports ---
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

});


