<?php

namespace App\Http\Controllers;

use App\Models\{
    Profile, Cycle, Classroom, Course, Hour, Practice,
    Attendance, StudentEvent, ClassSession, Setting, 
    Product, Permission, Internship, AcademicYear, ProfileAcademicYear
};
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics and analytics.
     */
    public function index(): View
    {
        return view('dashboard.index', [
            // Global statistics
            'totalStudents' => Profile::count(),
            'totalCourses' => Course::count(),
            'totalCycles' => Cycle::count(),
            'totalClasses' => Classroom::count(),
            
            // Detailed statistics
            'attendanceStats' => $this->getAttendanceStats(),
            'studentsByClass' => $this->getStudentsByClass(),
            'coursesPerCycle' => $this->getCoursesPerCycle(),
            'recentActivities' => $this->getRecentActivities(),
            
            // Top data
            'topClasses' => $this->getTopClasses(),
            'recentStudents' => Profile::latest()->take(5)->get(),
            'upcomingClasses' => ClassSession::where('session_date', '>=', now())
                ->latest('session_date')
                ->take(5)
                ->with('course', 'classroom', 'hour')
                ->get(),
            
            // Metrics
            'attendanceRate' => $this->calculateAttendanceRate(),
            'absenteeRate' => $this->calculateAbsenteeRate(),
            'studentToClassRatio' => $this->calculateStudentToClassRatio(),
        ]);
    }

    /**
     * Get attendance statistics by course.
     */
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
        $students = Profile::select('class_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('class_id')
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
