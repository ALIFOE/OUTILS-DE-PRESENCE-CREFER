<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index()
    {
        $internships = Internship::all();
        return view('internships.index', compact('internships'));
    }

    public function create()
    {
        $this->authorize('create', Internship::class);
        return view('internships.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Internship::class);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after:startDate',
            'duration' => 'nullable|string|max:255',
            'report' => 'nullable|string',
            'company' => 'nullable|string|max:255',
            'place' => 'nullable|string|max:255',
        ]);

        Internship::create($validated);

        return redirect()->route('internships.index')
            ->with('success', 'Stage créé avec succès.');
    }

    public function show(Internship $internship)
    {
        return view('internships.show', compact('internship'));
    }

    public function edit(Internship $internship)
    {
        $this->authorize('update', $internship);
        return view('internships.edit', compact('internship'));
    }

    public function update(Request $request, Internship $internship)
    {
        $this->authorize('update', $internship);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after:startDate',
            'duration' => 'nullable|string|max:255',
            'report' => 'nullable|string',
            'company' => 'nullable|string|max:255',
            'place' => 'nullable|string|max:255',
        ]);

        $internship->update($validated);

        return redirect()->route('internships.show', $internship)
            ->with('success', 'Stage modifié avec succès.');
    }

    public function destroy(Internship $internship)
    {
        $this->authorize('delete', $internship);
        
        $internship->delete();

        return redirect()->route('internships.index')
            ->with('success', 'Stage supprimé avec succès.');
    }
}
