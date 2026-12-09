<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/create-site', [App\Http\Controllers\SiteController::class, 'index'])->name('sites.create');
    Route::post('/store_site', [App\Http\Controllers\SiteController::class, 'store'])->name('sites.store');
    Route::get('/view-site', [App\Http\Controllers\SiteController::class, 'viewSite'])->name('sites.index');

    // User Management
    Route::get('/users', [App\Http\Controllers\Usercontroller::class, 'index'])->name('users.index');

    // Employee Management Routes
    Route::get('/employe', [App\Http\Controllers\EmployeeController::class, 'index']);
    Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [App\Http\Controllers\EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees/store', [App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{id}', [App\Http\Controllers\EmployeeController::class, 'show'])->name('employees.show');
    Route::get('/employees/{id}/edit', [App\Http\Controllers\EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{id}', [App\Http\Controllers\EmployeeController::class, 'update'])->name('employees.update');
    Route::patch('/employees/{id}/deactivate', [App\Http\Controllers\EmployeeController::class, 'deactivate'])->name('employees.deactivate');
    Route::delete('/employees/{id}', [App\Http\Controllers\EmployeeController::class, 'destroy'])->name('employees.destroy');

    // Attendance & QR Scanner Routes
    Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scanner', [App\Http\Controllers\AttendanceController::class, 'scanner'])->name('attendance.scanner');
    Route::post('/attendance/scan', [App\Http\Controllers\AttendanceController::class, 'scan'])->name('attendance.scan');
    Route::get('/employees/{id}/attendance', [App\Http\Controllers\AttendanceController::class, 'employeeAttendance'])->name('employees.attendance');
});