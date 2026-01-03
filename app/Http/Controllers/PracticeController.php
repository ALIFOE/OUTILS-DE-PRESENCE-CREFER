<?php

namespace App\Http\Controllers;

use App\Models\Practice;
use Illuminate\Http\Request;

class PracticeController extends Controller
{
    public function index()
    {
        $practices = Practice::all();
        return view('practices.index', compact('practices'));
    }

    public function create()
    {
        $this->authorize('create', Practice::class);
        return view('practices.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Practice::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'practiceType' => 'nullable|string|max:255',
            'practiceStatus' => 'nullable|in:planified,ongoing,completed,cancelled',
            'practiceLocation' => 'nullable|string|max:255',
        ]);

        Practice::create($validated);

        return redirect()->route('practices.index')
            ->with('success', 'Pratique créée avec succès.');
    }

    public function show(Practice $practice)
    {
        return view('practices.show', compact('practice'));
    }

    public function edit(Practice $practice)
    {
        $this->authorize('update', $practice);
        return view('practices.edit', compact('practice'));
    }

    public function update(Request $request, Practice $practice)
    {
        $this->authorize('update', $practice);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'practiceType' => 'nullable|string|max:255',
            'practiceStatus' => 'nullable|in:planified,ongoing,completed,cancelled',
            'practiceLocation' => 'nullable|string|max:255',
        ]);

        $practice->update($validated);

        return redirect()->route('practices.show', $practice)
            ->with('success', 'Pratique modifiée avec succès.');
    }

    public function destroy(Practice $practice)
    {
        $this->authorize('delete', $practice);
        
        $practice->delete();

        return redirect()->route('practices.index')
            ->with('success', 'Pratique supprimée avec succès.');
    }
}
