<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ClassSessionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\HourController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentEventController;
use App\Http\Controllers\ProfileAcademicYearController;
use App\Http\Controllers\ImportStudentController;
use App\Http\Controllers\AttendanceManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Management (only for admins)
    Route::middleware('admin')->group(function () {
        // Manage Admins
        Route::get('/admin/admins', [AdminManagementController::class, 'indexAdmins'])->name('admin.admins.index');
        Route::get('/admin/admins/create', [AdminManagementController::class, 'createAdmin'])->name('admin.admins.create');
        Route::post('/admin/admins', [AdminManagementController::class, 'storeAdmin'])->name('admin.admins.store');
        Route::get('/admin/admins/{admin}/edit', [AdminManagementController::class, 'editAdmin'])->name('admin.admins.edit');
        Route::put('/admin/admins/{admin}', [AdminManagementController::class, 'updateAdmin'])->name('admin.admins.update');
        Route::delete('/admin/admins/{admin}', [AdminManagementController::class, 'destroyAdmin'])->name('admin.admins.destroy');

        // Manage Teachers
        Route::get('/admin/teachers', [AdminManagementController::class, 'indexTeachers'])->name('admin.teachers.index');
        Route::get('/admin/teachers/create', [AdminManagementController::class, 'createTeacher'])->name('admin.teachers.create');
        Route::post('/admin/teachers', [AdminManagementController::class, 'storeTeacher'])->name('admin.teachers.store');
        Route::get('/admin/teachers/{teacher}/edit', [AdminManagementController::class, 'editTeacher'])->name('admin.teachers.edit');
        Route::put('/admin/teachers/{teacher}', [AdminManagementController::class, 'updateTeacher'])->name('admin.teachers.update');
        Route::delete('/admin/teachers/{teacher}', [AdminManagementController::class, 'destroyTeacher'])->name('admin.teachers.destroy');
    });
    
    // Students Management
    Route::resource('students', StudentController::class);
    
    // Import Students (Admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/admin/import-students', [ImportStudentController::class, 'showForm'])->name('admin.import-students');
        Route::post('/admin/import-students', [ImportStudentController::class, 'import'])->name('admin.import-students-process');
        Route::get('/admin/download-template', [ImportStudentController::class, 'downloadTemplate'])->name('admin.download-template');
    });
    
    // Courses Management
    Route::resource('courses', CourseController::class);
    Route::post('courses/{course}/enroll', [CourseController::class, 'enrollStudent'])->name('courses.enroll');
    
    // Class Sessions
    Route::resource('courses.sessions', ClassSessionController::class)->shallow();
    
    // Attendance
    Route::get('sessions/{classSession}/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('sessions/{classSession}/attendance', [AttendanceController::class, 'record'])->name('attendance.record');
    Route::post('sessions/{classSession}/attendance/bulk', [AttendanceController::class, 'bulkRecord'])->name('attendance.bulk');
    Route::get('students/{student}/attendance-report', [AttendanceController::class, 'studentReport'])->name('attendance.student-report');
    Route::get('courses/{courseId}/attendance-report', [AttendanceController::class, 'courseReport'])->name('attendance.course-report');
    
    // ====== GESTION ACADÉMIQUE ======
    Route::resource('cycles', CycleController::class);
    Route::resource('classrooms', ClassroomController::class);
    Route::resource('hours', HourController::class);
    Route::resource('academic-years', AcademicYearController::class);
    
    // ====== GESTION DES UTILISATEURS ======
    Route::resource('profiles', ProfileController::class);
    Route::resource('profile-academic-years', ProfileAcademicYearController::class);
    
    // ====== GESTION PÉDAGOGIQUE ======
    Route::resource('practices', PracticeController::class);
    Route::resource('internships', InternshipController::class);
    Route::resource('class-sessions', ClassSessionController::class);
    
    // ====== GESTION DES ABSENCES ======
    Route::resource('attendances', AttendanceController::class);
    Route::resource('permissions', PermissionController::class);
    
    // ====== GESTION HIERARCHIQUE DES PRÉSENCES ======
    Route::get('/attendance/select-year', [AttendanceManagementController::class, 'selectYear'])->name('attendance.select-year');
    Route::post('/attendance/select-filiere', [AttendanceManagementController::class, 'selectFiliere'])->name('attendance.select-filiere');
    Route::post('/attendance/view-courses', [AttendanceManagementController::class, 'viewCourses'])->name('attendance.view-courses');
    Route::get('/attendance/view-course/{courseId}', [AttendanceManagementController::class, 'viewCourse'])->name('attendance.view-course');
    Route::post('/attendance/record/{courseId}', [AttendanceManagementController::class, 'recordAttendance'])->name('attendance.record');
    
    // ====== GESTION DES ÉVÉNEMENTS ======
    Route::resource('student-events', StudentEventController::class);
    
    // ====== GESTION DES RESSOURCES ======
    Route::resource('products', ProductController::class);
    
    // ====== CONFIGURATION ======
    Route::resource('settings', SettingController::class)->except(['show', 'destroy']);
});

// Teacher routes
Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/teacher/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
    Route::get('/teacher/courses', [TeacherController::class, 'courses'])->name('teacher.courses');
    Route::get('/teacher/courses/{courseId}', [TeacherController::class, 'showCourse'])->name('teacher.course-detail');
    Route::post('/teacher/sessions/{sessionId}/attendance', [TeacherController::class, 'markAttendance'])->name('teacher.mark-attendance');
    Route::get('/teacher/courses/{courseId}/attendance-report', [TeacherController::class, 'attendanceReport'])->name('teacher.attendance-report');
    
    // Teacher additional routes
    Route::get('/teacher/grades', function() { return view('teacher.grades'); })->name('teacher.grades');
    Route::get('/teacher/students', function() { return view('teacher.students'); })->name('teacher.students');
    Route::get('/teacher/materials', function() { return view('teacher.materials'); })->name('teacher.materials');
});

// Student routes
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/courses', function() { return view('student.courses'); })->name('student.courses');
    Route::get('/student/attendance', function() { return view('student.attendance'); })->name('student.attendance');
    Route::get('/student/grades', function() { return view('student.grades'); })->name('student.grades');
    Route::get('/student/schedule', function() { return view('student.schedule'); })->name('student.schedule');
    Route::get('/student/internships', [InternshipController::class, 'index'])->name('student.internships');
    Route::get('/student/announcements', function() { return view('student.announcements'); })->name('student.announcements');
});

require __DIR__.'/auth.php';
