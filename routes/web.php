<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteExpenseController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Usercontroller;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // Sites
    Route::get('/view-site', [SiteController::class, 'viewSite'])->name('site.view');
    Route::get('/create-site', [SiteController::class, 'index'])->name('site.create');
    Route::post('/store_site', [SiteController::class, 'store'])->name('site.store');
    Route::get('/site-details/{id}', [SiteController::class, 'show'])->name('site.show');

    // Expenses
    Route::get('/expenses', [SiteExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses/store', [SiteExpenseController::class, 'store'])->name('expenses.store');

    // Employees
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');

    Route::get('/employe', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('/create-employee', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('/store-employee', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('/employee/success/{id}', [EmployeeController::class, 'success'])->name('employee.success');

    // QR Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scanner', [AttendanceController::class, 'scanner'])->name('attendance.scanner');
    Route::post('/attendance/record', [AttendanceController::class, 'recordAttendance'])->name('attendance.record');

    // User Management
    Route::get('/view_user', [Usercontroller::class, 'index'])->name('users.index');
});