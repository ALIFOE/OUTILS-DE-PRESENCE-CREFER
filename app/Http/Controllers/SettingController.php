<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Affiche les paramètres (singleton)
     */
    public function index()
    {
        $settings = Setting::first();
        return view('settings.index', compact('settings'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $this->authorize('create', Setting::class);
        return view('settings.create');
    }

    /**
     * Crée ou met à jour les paramètres (singleton)
     */
    public function store(Request $request)
    {
        $this->authorize('create', Setting::class);
        
        $validated = $request->validate([
            'landing_title.*' => 'nullable|string',
            'vision_title.*' => 'nullable|string',
            'vision_texts.*' => 'nullable|string',
            'advantages_title.*' => 'nullable|string',
            'tips_title.*' => 'nullable|string',
        ]);

        $setting = Setting::first() ?? new Setting();
        $setting->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Paramètres sauvegardés avec succès.');
    }

    /**
     * Affiche le formulaire de modification
     */
    public function edit()
    {
        $this->authorize('create', Setting::class);
        
        $settings = Setting::first();
        return view('settings.edit', compact('settings'));
    }

    /**
     * Met à jour les paramètres (singleton)
     */
    public function update(Request $request)
    {
        $this->authorize('create', Setting::class);
        
        $validated = $request->validate([
            'landing_title.*' => 'nullable|string',
            'vision_title.*' => 'nullable|string',
            'vision_texts.*' => 'nullable|string',
            'advantages_title.*' => 'nullable|string',
            'tips_title.*' => 'nullable|string',
        ]);

        $setting = Setting::first();
        if ($setting) {
            $setting->update($validated);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Paramètres modifiés avec succès.');
    }
}
