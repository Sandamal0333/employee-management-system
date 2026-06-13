<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\UserController;
use App\Models\Employee;
use App\Models\Department;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $employeeCount = Employee::count();
    $departmentCount = Department::count();
    $highestSalary = Employee::max('salary');
    $latestEmployee = Employee::latest()->first();

    $departmentLabels = Department::pluck('name');
    $departmentCounts = [];

    foreach ($departmentLabels as $deptName) {

        $count = Employee::whereHas('department', function ($q) use ($deptName) {
            $q->where('name', $deptName);
        })->count();

        $departmentCounts[] = $count;
    }

    return view('dashboard', compact(
        'employeeCount',
        'departmentCount',
        'highestSalary',
        'latestEmployee',
        'departmentLabels',
        'departmentCounts'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| AUTH USERS (Employee + HR + Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employees (View Only)
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])
        ->where('employee', '[0-9]+');

    // Leave Requests (Create Own Leave)
    Route::get('/leave/create', [LeaveRequestController::class, 'create']);
    Route::post('/leave', [LeaveRequestController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Departments
    Route::resource('/departments', DepartmentController::class);

    // Delete Employee
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

    // PDF Export
    Route::get('/employees/export/pdf', [EmployeeController::class, 'exportPdf']);

    // User Management
    Route::get('/users', [UserController::class, 'index']);
    Route::put('/users/{id}/role', [UserController::class, 'updateRole']);
});

Route::middleware(['auth', 'hr'])->group(function () {

    // Employee Management
    Route::get('/employees/create', [EmployeeController::class, 'create']);
    Route::post('/employees', [EmployeeController::class, 'store']);
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit']);
    Route::put('/employees/{employee}', [EmployeeController::class, 'update']);

    // Attendance
    Route::get('/attendance/report', [AttendanceController::class, 'report']);
    Route::resource('/attendance', AttendanceController::class)->except(['show']);

    // Leave Approval
    Route::get('/leave', [LeaveRequestController::class, 'index']);
    Route::put('/leave/{id}/approve', [LeaveRequestController::class, 'approve']);
    Route::put('/leave/{id}/reject', [LeaveRequestController::class, 'reject']);
    
});

require __DIR__ . '/auth.php';
