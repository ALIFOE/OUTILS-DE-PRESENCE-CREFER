<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;

class CycleController extends Controller
{
    /**
     * GET /cycles
     * Afficher la liste de toutes les ressources
     */
    public function index()
    {
        $cycles = Cycle::all();
        return view('cycles.index', compact('cycles'));
    }

    /**
     * GET /cycles/create
     * Afficher le formulaire de création
     */
    public function create()
    {
        $this->authorize('create', Cycle::class);
        return view('cycles.create');
    }

    /**
     * POST /cycles
     * Enregistrer une nouvelle ressource
     */
    public function store(Request $request)
    {
        $this->authorize('create', Cycle::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        Cycle::create($validated);

        return redirect()->route('cycles.index')
            ->with('success', 'Cycle créé avec succès.');
    }

    /**
     * GET /cycles/{id}
     * Afficher les détails d'une ressource
     */
    public function show(Cycle $cycle)
    {
        return view('cycles.show', compact('cycle'));
    }

    /**
     * GET /cycles/{id}/edit
     * Afficher le formulaire de modification
     */
    public function edit(Cycle $cycle)
    {
        $this->authorize('update', $cycle);
        return view('cycles.edit', compact('cycle'));
    }

    /**
     * PUT/PATCH /cycles/{id}
     * Mettre à jour une ressource
     */
    public function update(Request $request, Cycle $cycle)
    {
        $this->authorize('update', $cycle);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        $cycle->update($validated);

        return redirect()->route('cycles.show', $cycle)
            ->with('success', 'Cycle modifié avec succès.');
    }

    /**
     * DELETE /cycles/{id}
     * Supprimer une ressource
     */
    public function destroy(Cycle $cycle)
    {
        $this->authorize('delete', $cycle);
        
        $cycle->delete();

        return redirect()->route('cycles.index')
            ->with('success', 'Cycle supprimé avec succès.');
    }
}
