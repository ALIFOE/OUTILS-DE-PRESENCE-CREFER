<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileAcademicYearController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentEventController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HourController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes for Student Management System
Route::prefix('v1')->group(function () {
    // Cycles
    Route::apiResource('cycles', CycleController::class);

    // Classrooms
    Route::apiResource('classrooms', ClassroomController::class);

    // Courses
    Route::apiResource('courses', CourseController::class);

    // Academic Years
    Route::apiResource('academic-years', AcademicYearController::class);

    // Hours
    Route::apiResource('hours', HourController::class);

    // Profiles
    Route::apiResource('profiles', ProfileController::class);

    // Profile Academic Years
    Route::apiResource('profile-academic-years', ProfileAcademicYearController::class);

    // Practices
    Route::apiResource('practices', PracticeController::class);

    // Attendances
    Route::apiResource('attendances', AttendanceController::class);

    // Student Events
    Route::apiResource('student-events', StudentEventController::class);

    // Permissions
    Route::apiResource('permissions', PermissionController::class);

    // Internships
    Route::apiResource('internships', InternshipController::class);

    // Products (E-commerce)
    Route::apiResource('products', ProductController::class);

    // Settings
    Route::apiResource('settings', SettingController::class);
});

