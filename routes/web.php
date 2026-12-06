<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteExpenseController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (Login, Register, Logout)
Auth::routes();

<<<<<<< HEAD
// Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    //  Site Management Routes ---
    Route::get('/view-site', [SiteController::class, 'viewSite'])->name('site.view');
    Route::get('/create-site', [SiteController::class, 'index'])->name('site.create');
    Route::post('/store_site', [SiteController::class, 'store'])->name('site.store');
    Route::get('/site-details/{id}', [SiteController::class, 'show'])->name('site.show');

    //  Expenses Routes ---
    Route::get('/expenses', [SiteExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses/store', [SiteExpenseController::class, 'store'])->name('expenses.store');

    //  Employee Management Routes ---
    Route::get('/employe', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('/create-employee', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('/store-employee', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('/employee/success/{id}', [EmployeeController::class, 'success'])->name('employee.success');

    //  QR Attendance Routes ---
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scanner', [AttendanceController::class, 'scanner'])->name('attendance.scanner');
    Route::post('/attendance/record', [AttendanceController::class, 'recordAttendance'])->name('attendance.record');
});
=======
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/create-site',[App\Http\Controllers\SiteController::class,'index']);
Route::post('/store_site', [App\Http\Controllers\SiteController::class,'store']) ;
Route::get('/view-site', [App\Http\Controllers\SiteController::class, 'viewSite']);
Route::get('/employe', [App\Http\Controllers\EmployeeController::class, 'index']);
// Employee Management Routes
Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [App\Http\Controllers\EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees/store', [App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
>>>>>>> origin/main
