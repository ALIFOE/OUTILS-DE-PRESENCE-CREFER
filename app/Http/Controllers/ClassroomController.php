<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::all();
        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $this->authorize('create', Classroom::class);
        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Classroom::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Classroom::create($validated);

        return redirect()->route('classrooms.index')
            ->with('success', 'Salle de classe créée avec succès.');
    }

    public function show(Classroom $classroom)
    {
        return view('classrooms.show', compact('classroom'));
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update', $classroom);
        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.show', $classroom)
            ->with('success', 'Salle de classe modifiée avec succès.');
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', $classroom);
        
        $classroom->delete();

        return redirect()->route('classrooms.index')
            ->with('success', 'Salle de classe supprimée avec succès.');
    }
}
