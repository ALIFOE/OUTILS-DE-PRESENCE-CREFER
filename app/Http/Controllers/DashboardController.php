<?php

namespace App\Http\Controllers;

use App\Models\{
    Profile, Cycle, Classroom, Course, Hour, Practice,
    Attendance, StudentEvent, ClassSession, Setting, 
    Product, Permission, Internship, AcademicYear, ProfileAcademicYear, User
};
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index(): View
    {
        $user = auth()->user();
        $userProfile = $user ? Profile::where('user_id', $user->id)->first() : null;
        $role = $userProfile?->user_type ?? $user?->role ?? 'student';

        // Route to specific dashboard based on role
        if ($role === 'admin') {
            return $this->adminDashboard();
        } elseif ($role === 'teacher') {
            return $this->teacherDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    /**
     * Admin Dashboard - Full system overview and management
     */
    private function adminDashboard(): View
    {
        return view('dashboard.admin', [
            // Key statistics
            'totalStudents' => Profile::where('user_type', 'student')->count(),
            'totalTeachers' => Profile::where('user_type', 'teacher')->count(),
            'totalAdmins' => Profile::where('user_type', 'admin')->count(),
            'totalCourses' => Course::count(),
            'totalCycles' => Cycle::count(),
            'totalClasses' => Classroom::count(),
            'totalSessions' => ClassSession::count(),
            
            // Detailed statistics for admin
            'attendanceStats' => $this->getAttendanceStats(),
            'studentsByClass' => $this->getStudentsByClass(),
            'coursesPerCycle' => $this->getCoursesPerCycle(),
            'recentActivities' => $this->getRecentActivities(),
            
            // Top data
            'topClasses' => $this->getTopClasses(),
            'recentStudents' => Profile::where('user_type', 'student')->latest()->take(5)->get(),
            'upcomingClasses' => ClassSession::where('session_date', '>=', now())
                ->latest('session_date')
                ->take(5)
                ->with('course', 'classroom', 'hour')
                ->get(),
            
            // Metrics
            'attendanceRate' => $this->calculateAttendanceRate(),
            'absenteeRate' => $this->calculateAbsenteeRate(),
            'studentToClassRatio' => $this->calculateStudentToClassRatio(),
            
            // System info
            'systemHealthy' => true,
            'databaseStatus' => 'Healthy',
        ]);
    }

    /**
     * Teacher Dashboard - Classes, courses, and student management
     */
    private function teacherDashboard(): View
    {
        $user = auth()->user();
        $teacher = Profile::where('user_id', $user->id)->first();

        // Get courses taught by this teacher
        $courses = Course::where('teacher_id', $user->id)
            ->orWhereHas('classSessions', function ($query) use ($user) {
                $query->where('created_by', $user->id);
            })
            ->get();

        $courseIds = $courses->pluck('id')->toArray();

        return view('dashboard.teacher', [
            // Teacher's courses
            'myCourses' => $courses,
            'totalCourses' => $courses->count(),
            
            // Attendance info for teacher's courses
            'attendanceStats' => $this->getTeacherAttendanceStats($courseIds),
            'recentAttendances' => Attendance::whereIn('course_id', $courseIds)
                ->latest()
                ->take(10)
                ->with('profile', 'course')
                ->get(),
            
            // Classes and sessions
            'upcomingClasses' => ClassSession::whereIn('course_id', $courseIds)
                ->where('session_date', '>=', now())
                ->latest('session_date')
                ->take(5)
                ->with('course', 'classroom', 'hour')
                ->get(),
            
            'recentSessions' => ClassSession::whereIn('course_id', $courseIds)
                ->where('session_date', '<', now())
                ->latest('session_date')
                ->take(5)
                ->with('course', 'classroom', 'hour')
                ->get(),
            
            // Student tracking
            'myStudents' => Profile::where('user_type', 'student')
                ->whereHas('profileAcademicYears', function ($query) use ($courseIds) {
                    $query->whereHas('classroom');
                })
                ->take(10)
                ->get(),
            
            // Statistics
            'totalAttendances' => Attendance::whereIn('course_id', $courseIds)->count(),
            'presentCount' => Attendance::whereIn('course_id', $courseIds)->where('is_student', true)->count(),
            'absentCount' => Attendance::whereIn('course_id', $courseIds)->where('is_student', false)->count(),
            'attendanceRate' => $this->calculateTeacherAttendanceRate($courseIds),
            
            // Recent activities
            'recentActivities' => $this->getTeacherRecentActivities($courseIds),
        ]);
    }

    /**
     * Student Dashboard - Personal progress and grades
     */
    private function studentDashboard(): View
    {
        $user = auth()->user();
        $student = Profile::where('user_id', $user->id)->first();

        // Get student's profile academic year info
        $profileAcademicYear = $student ? $student->profileAcademicYears()->latest()->first() : null;
        $classroom = $student ? $student->classroom : null;

        // Get courses for student's classroom
        $courses = $classroom ? $classroom->courses()->get() : collect([]);
        $courseIds = $courses->pluck('id')->toArray();

        return view('dashboard.student', [
            // Personal info
            'student' => $student,
            'classroom' => $classroom,
            'currentCycle' => $profileAcademicYear?->cycle,
            'currentYear' => $profileAcademicYear?->academic_year,
            
            // My courses
            'myCourses' => $courses,
            'totalCourses' => $courses->count(),
            
            // Attendance record
            'myAttendances' => Attendance::where('target_id', $student->id ?? null)
                ->latest()
                ->take(10)
                ->with('course', 'classSession')
                ->get(),
            
            'attendanceStats' => $this->getStudentAttendanceStats($student->id ?? null),
            
            // Upcoming classes
            'upcomingClasses' => ClassSession::whereIn('course_id', $courseIds)
                ->where('session_date', '>=', now())
                ->latest('session_date')
                ->take(5)
                ->with('course', 'classroom', 'hour')
                ->get(),
            
            // Events
            'myEvents' => $student ? StudentEvent::where('target_id', $student->id)->latest()->take(5)->get() : collect([]),
            
            // Statistics
            'totalPresentDays' => Attendance::where('target_id', $student->id ?? null)->where('is_student', true)->count(),
            'totalAbsentDays' => Attendance::where('target_id', $student->id ?? null)->where('is_student', false)->count(),
            'attendanceRate' => $this->calculateStudentAttendanceRate($student->id ?? null),
            
            // Recent activities
            'recentActivities' => $this->getStudentRecentActivities($student->id ?? null),
        ]);
    }

    // ==================== ADMIN HELPER METHODS ====================

    // ==================== TEACHER HELPER METHODS ====================

    /**
     * Get attendance statistics for teacher's courses.
     */
    private function getTeacherAttendanceStats(array $courseIds): array
    {
        $attendance = Attendance::select('course_id')
            ->whereIn('course_id', $courseIds)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_student = 1 THEN 1 ELSE 0 END) as present')
            ->groupBy('course_id')
            ->with('course')
            ->get();

        return $attendance->map(function ($item) {
            $rate = $item->total > 0 ? round(($item->present / $item->total) * 100, 2) : 0;
            return [
                'course' => $item->course->name ?? 'Unknown',
                'total' => $item->total,
                'present' => $item->present,
                'absent' => $item->total - $item->present,
                'rate' => $rate,
            ];
        })->toArray();
    }

    /**
     * Calculate attendance rate for teacher's courses.
     */
    private function calculateTeacherAttendanceRate(array $courseIds): float
    {
        $total = Attendance::whereIn('course_id', $courseIds)->count();
        if ($total === 0) return 0;

        $present = Attendance::whereIn('course_id', $courseIds)->where('is_student', true)->count();
        return round(($present / $total) * 100, 2);
    }

    /**
     * Get recent activities for teacher.
     */
    private function getTeacherRecentActivities(array $courseIds): array
    {
        $activities = [];

        // Recent attendances
        $recentAttendances = Attendance::whereIn('course_id', $courseIds)->latest()->take(5)->with('profile', 'course')->get();
        foreach ($recentAttendances as $attendance) {
            $status = $attendance->is_student ? 'Présent' : 'Absent';
            $activities[] = [
                'type' => 'attendance',
                'message' => "{$attendance->profile?->full_name} - {$attendance->course?->name} ({$status})",
                'time' => $attendance->created_at,
            ];
        }

        // Recent sessions
        $recentSessions = ClassSession::whereIn('course_id', $courseIds)->latest()->take(3)->with('course', 'classroom')->get();
        foreach ($recentSessions as $session) {
            $activities[] = [
                'type' => 'session',
                'message' => "Cours: {$session->course?->name} - Salle: {$session->classroom?->name}",
                'time' => $session->created_at,
            ];
        }

        usort($activities, function ($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 10);
    }

    // ==================== STUDENT HELPER METHODS ====================

    /**
     * Get attendance statistics for student.
     */
    private function getStudentAttendanceStats($studentId): array
    {
        if (!$studentId) return [];

        $attendance = Attendance::where('target_id', $studentId)
            ->select('course_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_student = 1 THEN 1 ELSE 0 END) as present')
            ->groupBy('course_id')
            ->with('course')
            ->get();

        return $attendance->map(function ($item) {
            $rate = $item->total > 0 ? round(($item->present / $item->total) * 100, 2) : 0;
            return [
                'course' => $item->course->name ?? 'Unknown',
                'total' => $item->total,
                'present' => $item->present,
                'absent' => $item->total - $item->present,
                'rate' => $rate,
            ];
        })->toArray();
    }

    /**
     * Calculate attendance rate for student.
     */
    private function calculateStudentAttendanceRate($studentId): float
    {
        if (!$studentId) return 0;

        $total = Attendance::where('target_id', $studentId)->count();
        if ($total === 0) return 0;

        $present = Attendance::where('target_id', $studentId)->where('is_student', true)->count();
        return round(($present / $total) * 100, 2);
    }

    /**
     * Get recent activities for student.
     */
    private function getStudentRecentActivities($studentId): array
    {
        if (!$studentId) return [];

        $activities = [];

        // Recent attendances
        $recentAttendances = Attendance::where('target_id', $studentId)->latest()->take(3)->with('course')->get();
        foreach ($recentAttendances as $attendance) {
            $status = $attendance->is_student ? 'Présent' : 'Absent';
            $activities[] = [
                'type' => 'attendance',
                'message' => "{$attendance->course?->name} ({$status})",
                'time' => $attendance->created_at,
            ];
        }

        // Recent events
        $recentEvents = StudentEvent::where('target_id', $studentId)->latest()->take(3)->get();
        foreach ($recentEvents as $event) {
            $activities[] = [
                'type' => 'event',
                'message' => "{$event->event_type}",
                'time' => $event->created_at,
            ];
        }

        usort($activities, function ($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 10);
    }

    // ==================== SHARED HELPER METHODS ====================
    private function getAttendanceStats(): array
    {
        $attendance = Attendance::select('course_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_student = 1 THEN 1 ELSE 0 END) as present')
            ->groupBy('course_id')
            ->with('course')
            ->get();

        return $attendance->map(function ($item) {
            $rate = $item->total > 0 ? round(($item->present / $item->total) * 100, 2) : 0;
            return [
                'course' => $item->course->name ?? 'Unknown',
                'total' => $item->total,
                'present' => $item->present,
                'absent' => $item->total - $item->present,
                'rate' => $rate,
            ];
        })->toArray();
    }

    /**
     * Get students grouped by classroom.
     */
    private function getStudentsByClass(): array
    {
        $students = Profile::select('classroom_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('classroom_id')
            ->with('classroom')
            ->get();

        return $students->map(function ($item) {
            return [
                'classroom' => $item->classroom->name ?? 'Unknown',
                'total' => $item->total,
            ];
        })->sortByDesc('total')->toArray();
    }

    /**
     * Get courses per cycle.
     */
    private function getCoursesPerCycle(): array
    {
        $cycles = Cycle::select('id', 'name')
            ->withCount('profiles as students')
            ->get();

        $data = [];
        foreach ($cycles as $cycle) {
            $courseCount = Course::whereHas('classSessions', function ($query) use ($cycle) {
                $query->whereHas('classroom', function ($q) use ($cycle) {
                    $q->whereHas('profileAcademicYears', function ($qa) use ($cycle) {
                        $qa->where('cycle_id', $cycle->id);
                    });
                });
            })->count();

            $data[] = [
                'cycle' => $cycle->name,
                'courses' => $courseCount,
                'students' => $cycle->students,
            ];
        }

        return $data;
    }

    /**
     * Get recent activities (last 10).
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent students
        $recentProfiles = Profile::latest()->take(3)->get();
        foreach ($recentProfiles as $profile) {
            $activities[] = [
                'type' => 'student',
                'message' => "Nouvel étudiant: {$profile->full_name}",
                'time' => $profile->created_at,
            ];
        }

        // Recent attendances
        $recentAttendances = Attendance::latest()->take(3)->with('profile', 'course')->get();
        foreach ($recentAttendances as $attendance) {
            $status = $attendance->is_student ? 'Présent' : 'Absent';
            $activities[] = [
                'type' => 'attendance',
                'message' => "{$attendance->profile?->full_name} - {$attendance->course?->name} ({$status})",
                'time' => $attendance->created_at,
            ];
        }

        // Recent events
        $recentEvents = StudentEvent::latest()->take(3)->with('profile')->get();
        foreach ($recentEvents as $event) {
            $activities[] = [
                'type' => 'event',
                'message' => "{$event->profile?->full_name} - {$event->event_type}",
                'time' => $event->created_at,
            ];
        }

        // Sort by time descending
        usort($activities, function ($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 10);
    }

    /**
     * Get top 5 classes by student count.
     */
    private function getTopClasses(): array
    {
        return Classroom::select('id', 'name')
            ->withCount('profiles as student_count')
            ->orderByDesc('student_count')
            ->take(5)
            ->get()
            ->map(function ($class) {
                return [
                    'name' => $class->name,
                    'students' => $class->student_count,
                ];
            })->toArray();
    }

    /**
     * Calculate overall attendance rate percentage.
     */
    private function calculateAttendanceRate(): float
    {
        $total = Attendance::count();
        if ($total === 0) return 0;

        $present = Attendance::where('is_student', true)->count();
        return round(($present / $total) * 100, 2);
    }

    /**
     * Calculate overall absentee rate percentage.
     */
    private function calculateAbsenteeRate(): float
    {
        $total = Attendance::count();
        if ($total === 0) return 0;

        $absent = Attendance::where('is_student', false)->count();
        return round(($absent / $total) * 100, 2);
    }

    /**
     * Calculate student to class ratio.
     */
    private function calculateStudentToClassRatio(): float
    {
        $totalStudents = Profile::count();
        $totalClasses = Classroom::count();

        if ($totalClasses === 0) return 0;

        return round($totalStudents / $totalClasses, 2);
    }
}
