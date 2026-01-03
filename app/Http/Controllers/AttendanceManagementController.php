<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Cycle;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Profile;
use App\Models\Attendance;
use Illuminate\View\View;
use Illuminate\Http\Request;

class AttendanceManagementController extends Controller
{
    /**
     * Step 1: Select Academic Year
     */
    public function selectYear(): View
    {
        $this->authorize('create', Attendance::class);

        $years = AcademicYear::orderBy('name', 'desc')->get();
        
        return view('attendance.select-year', [
            'years' => $years,
        ]);
    }

    /**
     * Step 2: Select Filiere/Classroom based on selected year
     */
    public function selectFiliere(Request $request): View
    {
        $this->authorize('create', Attendance::class);

        $request->validate([
            'year_id' => ['required', 'exists:st_academic_years,id'],
        ]);

        $year = AcademicYear::findOrFail($request->year_id);
        
        // Get all classrooms for this year
        $classrooms = Classroom::whereHas('profileAcademicYears', function ($query) use ($year) {
            $query->where('academic_year_id', $year->id);
        })
        ->distinct()
        ->orderBy('name')
        ->get();

        // Also get cycles (if organized by cycle)
        $cycles = Cycle::whereHas('profiles', function ($query) use ($year) {
            $query->whereHas('profileAcademicYears', function ($q) use ($year) {
                $q->where('academic_year_id', $year->id);
            });
        })
        ->distinct()
        ->orderBy('name')
        ->get();

        return view('attendance.select-filiere', [
            'year' => $year,
            'classrooms' => $classrooms,
            'cycles' => $cycles,
        ]);
    }

    /**
     * Step 3: View courses for selected filiere
     */
    public function viewCourses(Request $request): View
    {
        $this->authorize('create', Attendance::class);

        $request->validate([
            'year_id' => ['required', 'exists:st_academic_years,id'],
            'classroom_id' => ['required', 'exists:st_classrooms,id'],
        ]);

        $year = AcademicYear::findOrFail($request->year_id);
        $classroom = Classroom::findOrFail($request->classroom_id);

        // Get courses for this classroom
        $courses = Course::whereHas('classSessions', function ($query) use ($classroom) {
            $query->where('classroom_id', $classroom->id);
        })
        ->distinct()
        ->orderBy('name')
        ->get();

        // Get students in this classroom for this year
        $students = Profile::where('classroom_id', $classroom->id)
            ->where('user_type', 'student')
            ->whereHas('profileAcademicYears', function ($query) use ($year) {
                $query->where('academic_year_id', $year->id);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('attendance.view-courses', [
            'year' => $year,
            'classroom' => $classroom,
            'courses' => $courses,
            'students' => $students,
        ]);
    }

    /**
     * Step 4: View course details and students
     */
    public function viewCourse(Request $request, $courseId): View
    {
        $this->authorize('create', Attendance::class);

        $request->validate([
            'year_id' => ['required', 'exists:st_academic_years,id'],
            'classroom_id' => ['required', 'exists:st_classrooms,id'],
        ]);

        $year = AcademicYear::findOrFail($request->year_id);
        $classroom = Classroom::findOrFail($request->classroom_id);
        $course = Course::findOrFail($courseId);

        // Get students in this classroom
        $students = Profile::where('classroom_id', $classroom->id)
            ->where('user_type', 'student')
            ->whereHas('profileAcademicYears', function ($query) use ($year) {
                $query->where('academic_year_id', $year->id);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        // Get sessions for this course in this classroom
        $sessions = $course->classSessions()
            ->where('classroom_id', $classroom->id)
            ->orderBy('session_date', 'desc')
            ->get();

        // Get attendance records for this course in this classroom
        $attendanceRecords = Attendance::where('course_id', $course->id)
            ->whereIn('profile_id', $students->pluck('id'))
            ->get()
            ->groupBy('profile_id');

        return view('attendance.view-course', [
            'year' => $year,
            'classroom' => $classroom,
            'course' => $course,
            'students' => $students,
            'sessions' => $sessions,
            'attendanceRecords' => $attendanceRecords,
        ]);
    }

    /**
     * Record attendance for course
     */
    public function recordAttendance(Request $request, $courseId)
    {
        $this->authorize('create', Attendance::class);

        $request->validate([
            'year_id' => ['required', 'exists:st_academic_years,id'],
            'classroom_id' => ['required', 'exists:st_classrooms,id'],
            'attendance' => ['required', 'array'],
            'session_date' => ['required', 'date'],
        ]);

        $year = AcademicYear::findOrFail($request->year_id);
        $classroom = Classroom::findOrFail($request->classroom_id);
        $course = Course::findOrFail($courseId);

        $attendance = $request->input('attendance', []);
        $sessionDate = $request->input('session_date');

        $successCount = 0;
        $errorCount = 0;

        foreach ($attendance as $profileId => $isPresent) {
            try {
                $student = Profile::findOrFail($profileId);

                // Check if attendance already recorded for this date
                $existingAttendance = Attendance::where('target_id', $profileId)
                    ->where('course_id', $course->id)
                    ->whereDate('created_at', $sessionDate)
                    ->first();

                if ($existingAttendance) {
                    // Update existing
                    $existingAttendance->update([
                        'is_student' => (bool) $isPresent,
                    ]);
                } else {
                    // Create new
                    Attendance::create([
                        'target_id' => $profileId,
                        'date' => $sessionDate,
                        'course_id' => $course->id,
                        'is_student' => (bool) $isPresent,
                    ]);
                }

                $successCount++;
            } catch (\Exception $e) {
                $errorCount++;
            }
        }

        return redirect()->route('attendance.view-course', [
            'courseId' => $courseId,
            'year_id' => $year->id,
            'classroom_id' => $classroom->id,
        ])->with('success', "Présences enregistrées: $successCount étudiants");
    }
}
