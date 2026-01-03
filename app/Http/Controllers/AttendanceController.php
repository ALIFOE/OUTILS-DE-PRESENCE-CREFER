<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Profile;
use App\Models\Course;
use App\Models\Practice;
use App\Models\Hour;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with([
            'profile', 
            'course', 
            'practice', 
            'hour'
        ])->get();
        
        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $this->authorize('create', Attendance::class);
        
        $profiles = Profile::all();
        $courses = Course::all();
        $practices = Practice::all();
        $hours = Hour::all();
        
        return view('attendances.create', compact('profiles', 'courses', 'practices', 'hours'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Attendance::class);
        
        $validated = $request->validate([
            'target_id' => 'required|exists:profiles,id',
            'date' => 'required|date',
            'course_id' => 'nullable|exists:st_courses,id',
            'practice_id' => 'nullable|exists:st_practices,id',
            'hour_id' => 'nullable|exists:st_hours,id',
            'status' => 'required|in:present,absent,late,justified',
            'observations' => 'nullable|string',
        ]);

        // Au moins un de course_id ou practice_id doit être présent
        if (empty($validated['course_id']) && empty($validated['practice_id'])) {
            return back()->withErrors('Vous devez sélectionner un cours ou une pratique.');
        }

        Attendance::create($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Présence enregistrée avec succès.');
    }

    public function show(Attendance $attendance)
    {
        $this->authorize('view', $attendance);
        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $this->authorize('update', $attendance);
        
        $profiles = Profile::all();
        $courses = Course::all();
        $practices = Practice::all();
        $hours = Hour::all();
        
        return view('attendances.edit', compact('attendance', 'profiles', 'courses', 'practices', 'hours'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->authorize('update', $attendance);
        
        $validated = $request->validate([
            'target_id' => 'required|exists:profiles,id',
            'date' => 'required|date',
            'course_id' => 'nullable|exists:st_courses,id',
            'practice_id' => 'nullable|exists:st_practices,id',
            'hour_id' => 'nullable|exists:st_hours,id',
            'status' => 'required|in:present,absent,late,justified',
            'observations' => 'nullable|string',
        ]);

        if (empty($validated['course_id']) && empty($validated['practice_id'])) {
            return back()->withErrors('Vous devez sélectionner un cours ou une pratique.');
        }

        $attendance->update($validated);

        return redirect()->route('attendances.show', $attendance)
            ->with('success', 'Présence modifiée avec succès.');
    }

    public function destroy(Attendance $attendance)
    {
        $this->authorize('delete', $attendance);
        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Présence supprimée avec succès.');
    }
}
