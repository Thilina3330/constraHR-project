<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/create-site',[App\Http\Controllers\SiteController::class,'index']);
Route::post('/store_site', [App\Http\Controllers\SiteController::class,'store']) ;
Route::get('/view-site', [App\Http\Controllers\SiteController::class, 'viewSite']);
Route::get('/sites/{id}', [App\Http\Controllers\SiteController::class, 'show'])->name('sites.show');
Route::get('/employe', [App\Http\Controllers\EmployeeController::class, 'index']);
// Employee Management Routes
Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [App\Http\Controllers\EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees/store', [App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{id}', [App\Http\Controllers\EmployeeController::class, 'show'])->name('employees.show');

// QR Attendance Routes
Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/attendance/scan', [App\Http\Controllers\AttendanceController::class, 'scan'])->name('attendance.scan');

// Daily Progress Routes
Route::get('/progress', [App\Http\Controllers\ProgressController::class, 'index'])->name('progress.index');
Route::post('/progress', [App\Http\Controllers\ProgressController::class, 'store'])->name('progress.store');

// Expense Routes
Route::get('/expenses', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
Route::get('/expenses/create', [App\Http\Controllers\ExpenseController::class, 'create'])->name('expenses.create');
Route::post('/expenses', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');

// Reports, Notifications, Profile & Settings Routes
Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
Route::get('/settings', [App\Http\Controllers\ProfileController::class, 'settings'])->name('settings.index');

// Leave Management Routes
Route::get('/leaves', [App\Http\Controllers\LeaveController::class, 'index'])->name('leaves.index');
Route::post('/leaves', [App\Http\Controllers\LeaveController::class, 'store'])->name('leaves.store');
Route::post('/leaves/{id}/status', [App\Http\Controllers\LeaveController::class, 'updateStatus'])->name('leaves.status');

// Payroll Management Routes
Route::get('/payroll', [App\Http\Controllers\PayrollController::class, 'index'])->name('payroll.index');
Route::post('/payroll', [App\Http\Controllers\PayrollController::class, 'store'])->name('payroll.store');