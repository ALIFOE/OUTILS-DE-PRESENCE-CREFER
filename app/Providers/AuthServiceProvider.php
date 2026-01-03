<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use App\Models\Profile;
use App\Models\Course;
use App\Models\ClassSession;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Cycle;
use App\Models\Hour;
use App\Models\StudentEvent;
use App\Models\Practice;
use App\Models\Internship;
use App\Models\AcademicYear;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Permission;
use App\Models\ProfileAcademicYear;
use App\Policies\UserPolicy;
use App\Policies\ProfilePolicy;
use App\Policies\CoursePolicy;
use App\Policies\ClassSessionPolicy;
use App\Policies\AttendancePolicy;
use App\Policies\GeneralPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Profile::class => ProfilePolicy::class,
        Course::class => CoursePolicy::class,
        ClassSession::class => ClassSessionPolicy::class,
        Attendance::class => AttendancePolicy::class,
        Classroom::class => GeneralPolicy::class,
        Cycle::class => GeneralPolicy::class,
        Hour::class => GeneralPolicy::class,
        StudentEvent::class => GeneralPolicy::class,
        Practice::class => GeneralPolicy::class,
        Internship::class => GeneralPolicy::class,
        AcademicYear::class => GeneralPolicy::class,
        Setting::class => GeneralPolicy::class,
        Product::class => GeneralPolicy::class,
        Permission::class => GeneralPolicy::class,
        ProfileAcademicYear::class => GeneralPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Define Gates
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('isTeacher', function (User $user) {
            return $user->role === 'teacher';
        });

        Gate::define('isStudent', function (User $user) {
            return $user->role === 'student';
        });

        Gate::define('isTeacherOrAdmin', function (User $user) {
            return in_array($user->role, ['admin', 'teacher']);
        });

        // Admin Gates
        Gate::define('manageUsers', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manageCourses', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manageClassrooms', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manageCycles', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manageAcademicYears', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manageSettings', function (User $user) {
            return $user->role === 'admin';
        });

        // Teacher Gates
        Gate::define('recordAttendance', function (User $user) {
            return in_array($user->role, ['admin', 'teacher']);
        });

        Gate::define('viewReports', function (User $user) {
            return in_array($user->role, ['admin', 'teacher']);
        });

        Gate::define('manageSessions', function (User $user) {
            return in_array($user->role, ['admin', 'teacher']);
        });

        // Student Gates
        Gate::define('viewOwnAttendance', function (User $user) {
            return $user->role === 'student' || $user->role === 'admin';
        });

        Gate::define('viewOwnProfile', function (User $user) {
            return !empty($user->role);
        });

        Gate::define('viewDashboard', function (User $user) {
            return !empty($user->role);
        });
    }
}
