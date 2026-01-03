<?php

namespace App\Http\Controllers;

use App\Models\Hour;
use Illuminate\Http\Request;

class HourController extends Controller
{
    public function index()
    {
        $hours = Hour::all();
        return view('hours.index', compact('hours'));
    }

    public function create()
    {
        $this->authorize('create', Hour::class);
        return view('hours.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Hour::class);
        
        $validated = $request->validate([
            'time_slot' => 'required|string|max:255',
        ]);

        Hour::create($validated);

        return redirect()->route('hours.index')
            ->with('success', 'Créneau horaire créé avec succès.');
    }

    public function show(Hour $hour)
    {
        return view('hours.show', compact('hour'));
    }

    public function edit(Hour $hour)
    {
        $this->authorize('update', $hour);
        return view('hours.edit', compact('hour'));
    }

    public function update(Request $request, Hour $hour)
    {
        $this->authorize('update', $hour);
        
        $validated = $request->validate([
            'time_slot' => 'required|string|max:255',
        ]);

        $hour->update($validated);

        return redirect()->route('hours.show', $hour)
            ->with('success', 'Créneau horaire modifié avec succès.');
    }

    public function destroy(Hour $hour)
    {
        $this->authorize('delete', $hour);
        
        $hour->delete();

        return redirect()->route('hours.index')
            ->with('success', 'Créneau horaire supprimé avec succès.');
    }
}
