<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Cycle;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::with(['cycle', 'classroom'])->get();
        return view('profiles.index', compact('profiles'));
    }

    public function create()
    {
        $this->authorize('create', Profile::class);
        
        $cycles = Cycle::all();
        $classrooms = Classroom::all();
        return view('profiles.create', compact('cycles', 'classrooms'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Profile::class);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:profiles',
            'phone' => 'nullable|string|max:20',
            'sex' => 'nullable|in:M,F',
            'dob' => 'nullable|date',
            'pob' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'prefecture' => 'nullable|string|max:255',
            'last_degree' => 'nullable|string|max:255',
            'degree_date' => 'nullable|date',
            'user_type' => 'required|in:student,teacher,admin',
            'cycle_id' => 'nullable|exists:st_cycles,id',
            'classroom_id' => 'nullable|exists:st_classrooms,id',
        ]);

        Profile::create($validated);

        return redirect()->route('profiles.index')
            ->with('success', 'Profil créé avec succès.');
    }

    public function show(Profile $profile)
    {
        $this->authorize('view', $profile);
        return view('profiles.show', compact('profile'));
    }

    public function edit(Profile $profile)
    {
        $this->authorize('update', $profile);
        
        $cycles = Cycle::all();
        $classrooms = Classroom::all();
        return view('profiles.edit', compact('profile', 'cycles', 'classrooms'));
    }

    public function update(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:profiles,email,' . $profile->id,
            'phone' => 'nullable|string|max:20',
            'sex' => 'nullable|in:M,F',
            'dob' => 'nullable|date',
            'pob' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'prefecture' => 'nullable|string|max:255',
            'last_degree' => 'nullable|string|max:255',
            'degree_date' => 'nullable|date',
            'user_type' => 'required|in:student,teacher,admin',
            'cycle_id' => 'nullable|exists:st_cycles,id',
            'classroom_id' => 'nullable|exists:st_classrooms,id',
        ]);

        $profile->update($validated);

        return redirect()->route('profiles.show', $profile)
            ->with('success', 'Profil modifié avec succès.');
    }

    public function destroy(Profile $profile)
    {
        $this->authorize('delete', $profile);
        
        $profile->delete();

        return redirect()->route('profiles.index')
            ->with('success', 'Profil supprimé avec succès.');
    }
}
