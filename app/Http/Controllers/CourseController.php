<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     */
    public function index()
    {
        // Check if this is an API request
        if (request()->expectsJson()) {
            $courses = Course::all();
            return response()->json($courses);
        }

        $courses = Course::latest()->paginate(15);
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create(): View
    {
        $this->authorize('create', Course::class);
        return view('courses.create');
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Course::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:courses,code',
            'duration_hours' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Cours créé avec succès.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): View
    {
        $students = $course->students()->paginate(15);
        $classSessions = $course->classSessions()->latest()->paginate(15);
        return view('courses.show', compact('course', 'students', 'classSessions'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course): View
    {
        $this->authorize('update', $course);
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:courses,code,' . $course->id,
            'duration_hours' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Cours mis à jour avec succès.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Cours supprimé avec succès.');
    }

    /**
     * Enroll a student in a course.
     */
    public function enrollStudent(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('manage', $course);
        
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $course->students()->syncWithoutDetaching([
            $validated['student_id'] => [
                'enrollment_status' => 'active',
                'enrollment_date' => now()->toDateString(),
            ]
        ]);

        return redirect()->back()->with('success', 'Étudiant inscrit au cours avec succès.');
    }
}
