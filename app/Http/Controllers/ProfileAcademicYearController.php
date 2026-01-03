<?php

namespace App\Http\Controllers;

use App\Models\ProfileAcademicYear;
use App\Models\Profile;
use App\Models\AcademicYear;
use App\Models\Cycle;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ProfileAcademicYearController extends Controller
{
    public function index()
    {
        $enrollments = ProfileAcademicYear::with([
            'profile',
            'academicYear',
            'cycle',
            'classroom'
        ])->get();
        
        return view('profile-academic-years.index', compact('enrollments'));
    }

    public function create()
    {
        $this->authorize('create', ProfileAcademicYear::class);
        
        $profiles = Profile::all();
        $academicYears = AcademicYear::all();
        $cycles = Cycle::all();
        $classrooms = Classroom::all();
        
        return view('profile-academic-years.create', compact('profiles', 'academicYears', 'cycles', 'classrooms'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', ProfileAcademicYear::class);
        
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'academic_year_id' => 'required|exists:st_academic_years,id',
            'cycle_id' => 'required|exists:st_cycles,id',
            'classroom_id' => 'required|exists:st_classrooms,id',
            'enrollmentStatus' => 'nullable|in:active,suspended,completed,failed',
        ]);

        ProfileAcademicYear::create($validated);

        return redirect()->route('profile-academic-years.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    public function show(ProfileAcademicYear $profileAcademicYear)
    {
        return view('profile-academic-years.show', compact('profileAcademicYear'));
    }

    public function edit(ProfileAcademicYear $profileAcademicYear)
    {
        $this->authorize('update', $profileAcademicYear);
        
        $profiles = Profile::all();
        $academicYears = AcademicYear::all();
        $cycles = Cycle::all();
        $classrooms = Classroom::all();
        
        return view('profile-academic-years.edit', compact(
            'profileAcademicYear',
            'profiles',
            'academicYears',
            'cycles',
            'classrooms'
        ));
    }

    public function update(Request $request, ProfileAcademicYear $profileAcademicYear)
    {
        $this->authorize('update', $profileAcademicYear);
        
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'academic_year_id' => 'required|exists:st_academic_years,id',
            'cycle_id' => 'required|exists:st_cycles,id',
            'classroom_id' => 'required|exists:st_classrooms,id',
            'enrollmentStatus' => 'nullable|in:active,suspended,completed,failed',
        ]);

        $profileAcademicYear->update($validated);

        return redirect()->route('profile-academic-years.show', $profileAcademicYear)
            ->with('success', 'Inscription modifiée avec succès.');
    }

    public function destroy(ProfileAcademicYear $profileAcademicYear)
    {
        $this->authorize('delete', $profileAcademicYear);
        
        $profileAcademicYear->delete();

        return redirect()->route('profile-academic-years.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }
}
