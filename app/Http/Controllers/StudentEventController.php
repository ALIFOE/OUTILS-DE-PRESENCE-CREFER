<?php

namespace App\Http\Controllers;

use App\Models\StudentEvent;
use App\Models\Profile;
use Illuminate\Http\Request;

class StudentEventController extends Controller
{
    public function index()
    {
        $events = StudentEvent::with('profile')->get();
        return view('student-events.index', compact('events'));
    }

    public function create()
    {
        $this->authorize('create', StudentEvent::class);
        
        $profiles = Profile::all();
        return view('student-events.create', compact('profiles'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', StudentEvent::class);
        
        $validated = $request->validate([
            'student_id' => 'required|exists:profiles,id',
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'type' => 'nullable|in:academic,sports,cultural,social,other',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:planned,ongoing,completed,cancelled',
            'description' => 'nullable|string',
        ]);

        StudentEvent::create($validated);

        return redirect()->route('student-events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    public function show(StudentEvent $studentEvent)
    {
        return view('student-events.show', compact('studentEvent'));
    }

    public function edit(StudentEvent $studentEvent)
    {
        $this->authorize('update', $studentEvent);
        
        $profiles = Profile::all();
        return view('student-events.edit', compact('studentEvent', 'profiles'));
    }

    public function update(Request $request, StudentEvent $studentEvent)
    {
        $this->authorize('update', $studentEvent);
        
        $validated = $request->validate([
            'student_id' => 'required|exists:profiles,id',
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'type' => 'nullable|in:academic,sports,cultural,social,other',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:planned,ongoing,completed,cancelled',
            'description' => 'nullable|string',
        ]);

        $studentEvent->update($validated);

        return redirect()->route('student-events.show', $studentEvent)
            ->with('success', 'Événement modifié avec succès.');
    }

    public function destroy(StudentEvent $studentEvent)
    {
        $this->authorize('delete', $studentEvent);
        
        $studentEvent->delete();

        return redirect()->route('student-events.index')
            ->with('success', 'Événement supprimé avec succès.');
    }
}
