<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::all();
        return view('academic-years.index', compact('academicYears'));
    }

    public function create()
    {
        $this->authorize('create', AcademicYear::class);
        return view('academic-years.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', AcademicYear::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'nullable|in:pending,active,closed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        AcademicYear::create($validated);

        return redirect()->route('academic-years.index')
            ->with('success', 'Année académique créée avec succès.');
    }

    public function show(AcademicYear $academicYear)
    {
        return view('academic-years.show', compact('academicYear'));
    }

    public function edit(AcademicYear $academicYear)
    {
        $this->authorize('update', $academicYear);
        return view('academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $this->authorize('update', $academicYear);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'nullable|in:pending,active,closed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        $academicYear->update($validated);

        return redirect()->route('academic-years.show', $academicYear)
            ->with('success', 'Année académique modifiée avec succès.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $this->authorize('delete', $academicYear);
        
        $academicYear->delete();

        return redirect()->route('academic-years.index')
            ->with('success', 'Année académique supprimée avec succès.');
    }
}
