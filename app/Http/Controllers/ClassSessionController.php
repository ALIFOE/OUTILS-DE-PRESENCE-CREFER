<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Hour;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassSessionController extends Controller
{
    public function index()
    {
        $sessions = ClassSession::with(['course', 'hour', 'classroom'])->get();
        return view('class-sessions.index', compact('sessions'));
    }

    public function create()
    {
        $this->authorize('create', ClassSession::class);
        
        $courses = Course::all();
        $hours = Hour::all();
        $classrooms = Classroom::all();
        return view('class-sessions.create', compact('courses', 'hours', 'classrooms'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', ClassSession::class);
        
        $validated = $request->validate([
            'course_id' => 'required|exists:st_courses,id',
            'date' => 'required|date',
            'hour_id' => 'required|exists:st_hours,id',
            'classroom_id' => 'required|exists:st_classrooms,id',
            'status' => 'nullable|in:scheduled,completed,cancelled',
            'duration' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        ClassSession::create($validated);

        return redirect()->route('class-sessions.index')
            ->with('success', 'Séance de classe créée avec succès.');
    }

    public function show(ClassSession $classSession)
    {
        return view('class-sessions.show', compact('classSession'));
    }

    public function edit(ClassSession $classSession)
    {
        $this->authorize('update', $classSession);
        
        $courses = Course::all();
        $hours = Hour::all();
        $classrooms = Classroom::all();
        return view('class-sessions.edit', compact('classSession', 'courses', 'hours', 'classrooms'));
    }

    public function update(Request $request, ClassSession $classSession)
    {
        $this->authorize('update', $classSession);
        
        $validated = $request->validate([
            'course_id' => 'required|exists:st_courses,id',
            'date' => 'required|date',
            'hour_id' => 'required|exists:st_hours,id',
            'classroom_id' => 'required|exists:st_classrooms,id',
            'status' => 'nullable|in:scheduled,completed,cancelled',
            'duration' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $classSession->update($validated);

        return redirect()->route('class-sessions.show', $classSession)
            ->with('success', 'Séance de classe modifiée avec succès.');
    }

    public function destroy(ClassSession $classSession)
    {
        $this->authorize('delete', $classSession);
        
        $classSession->delete();

        return redirect()->route('class-sessions.index')
            ->with('success', 'Séance de classe supprimée avec succès.');
    }
}
