<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ClassSession;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    /**
     * Dashboard de l'enseignant
     */
    public function dashboard()
    {
        $teacher = Auth::user();
        $courses = $teacher->courses()->with('students')->get();
        $totalStudents = $courses->sum(fn($course) => $courses->count());
        $upcomingSessions = ClassSession::whereIn('course_id', $courses->pluck('id'))
            ->where('session_date', '>=', now())
            ->orderBy('session_date')
            ->limit(5)
            ->get();

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'courses' => $courses,
            'totalStudents' => $courses->sum(fn($c) => $c->students->count()),
            'upcomingSessions' => $upcomingSessions,
        ]);
    }

    /**
     * Afficher les cours de l'enseignant
     */
    public function courses()
    {
        $teacher = Auth::user();
        $courses = $teacher->courses()->with('students', 'classSessions')->get();

        return view('teacher.courses', [
            'courses' => $courses,
        ]);
    }

    /**
     * Afficher les détails d'un cours
     */
    public function showCourse($courseId)
    {
        $teacher = Auth::user();
        $course = $teacher->courses()->findOrFail($courseId);
        $students = $course->students()->get();
        $sessions = $course->classSessions()->orderBy('session_date')->get();

        return view('teacher.course-detail', [
            'course' => $course,
            'students' => $students,
            'sessions' => $sessions,
        ]);
    }

    /**
     * Enregistrer les présences pour une session
     */
    public function markAttendance(Request $request, $sessionId)
    {
        $session = ClassSession::findOrFail($sessionId);
        $teacher = Auth::user();

        // Vérifier que c'est son cours
        if ($session->course->teacher_id !== $teacher->id) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
            'attendance.*.remarks' => 'nullable|string|max:500',
        ]);

        foreach ($validated['attendance'] as $record) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $record['student_id'],
                    'class_session_id' => $sessionId,
                ],
                [
                    'status' => $record['status'],
                    'remarks' => $record['remarks'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Présences enregistrées avec succès']);
    }

    /**
     * Afficher le rapport d'assiduité pour un cours
     */
    public function attendanceReport($courseId)
    {
        $teacher = Auth::user();
        $course = $teacher->courses()->findOrFail($courseId);
        $students = $course->students()->get();
        
        // Calculer les statistiques d'assiduité
        $attendanceStats = [];
        foreach ($students as $student) {
            $sessions = $course->classSessions()->count();
            $attended = Attendance::where('student_id', $student->id)
                ->whereIn('class_session_id', $course->classSessions()->pluck('id'))
                ->where('status', 'present')
                ->count();
            
            $attendanceStats[$student->id] = [
                'student' => $student,
                'total_sessions' => $sessions,
                'attended' => $attended,
                'percentage' => $sessions > 0 ? round(($attended / $sessions) * 100, 2) : 0,
            ];
        }

        return view('teacher.attendance-report', [
            'course' => $course,
            'attendanceStats' => $attendanceStats,
        ]);
    }
}
