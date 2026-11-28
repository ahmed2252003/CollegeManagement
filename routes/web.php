<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ReportsController;

use App\Http\Middleware\EnsureUserIsAdmin;


// ==========================================
// PUBLIC ROUTES - GUESTS ONLY
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});


// ==========================================
// AUTHENTICATED LOGOUT
// ==========================================

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ADMINISTRATOR-ONLY ROUTES
// ==========================================

Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Student Management
    Route::resource('students', StudentController::class);


    // Department Management
    Route::resource('departments', DepartmentController::class);


    // Course Management
    Route::resource('courses', CourseController::class);


    // Enrollment Management
    Route::resource('enrollments', EnrollmentController::class);


    // Reports & Analytics
    Route::get('/reports', [ReportsController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export/enrollments', [ReportsController::class, 'exportEnrollments'])
        ->name('reports.enrollments.export');

    Route::get('/reports/export/students', [ReportsController::class, 'exportStudents'])
        ->name('reports.students.export');

});
