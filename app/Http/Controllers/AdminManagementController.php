<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    /**
     * Afficher la liste des administrateurs
     */
    public function indexAdmins()
    {
        $admins = User::where('role', 'admin')->paginate(15);
        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Formulaire de création d'admin
     */
    public function createAdmin()
    {
        $this->authorize('manage', User::class);
        return view('admin.admins.create');
    }

    /**
     * Créer un nouvel administrateur
     */
    public function storeAdmin(Request $request)
    {
        $this->authorize('manage', User::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'admin';

        User::create($validated);

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur créé avec succès');
    }

    /**
     * Formulaire d'édition d'admin
     */
    public function editAdmin(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(403);
        }
        $this->authorize('manage', User::class);
        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * Mettre à jour un administrateur
     */
    public function updateAdmin(Request $request, User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(403);
        }
        $this->authorize('manage', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur modifié avec succès');
    }

    /**
     * Supprimer un administrateur
     */
    public function destroyAdmin(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(403);
        }
        $this->authorize('manage', User::class);

        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur supprimé avec succès');
    }

    /**
     * Afficher la liste des enseignants
     */
    public function indexTeachers()
    {
        $this->authorize('manage', User::class);
        
        $teachers = User::where('role', 'teacher')->with('courses')->paginate(15);
        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Formulaire de création d'enseignant
     */
    public function createTeacher()
    {
        $this->authorize('manage', User::class);
        return view('admin.teachers.create');
    }

    /**
     * Créer un nouvel enseignant
     */
    public function storeTeacher(Request $request)
    {
        $this->authorize('manage', User::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'teacher';

        User::create($validated);

        return redirect()->route('admin.teachers.index')->with('success', 'Enseignant créé avec succès');
    }

    /**
     * Formulaire d'édition d'enseignant
     */
    public function editTeacher(User $teacher)
    {
        if ($teacher->role !== 'teacher') {
            abort(403);
        }
        $this->authorize('manage', User::class);
        
        $courses = $teacher->courses;
        return view('admin.teachers.edit', compact('teacher', 'courses'));
    }

    /**
     * Mettre à jour un enseignant
     */
    public function updateTeacher(Request $request, User $teacher)
    {
        if ($teacher->role !== 'teacher') {
            abort(403);
        }
        $this->authorize('manage', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'password' => 'nullable|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $teacher->update($validated);

        return redirect()->route('admin.teachers.index')->with('success', 'Enseignant modifié avec succès');
    }

    /**
     * Supprimer un enseignant
     */
    public function destroyTeacher(User $teacher)
    {
        if ($teacher->role !== 'teacher') {
            abort(403);
        }
        $this->authorize('manage', User::class);

        $teacher->delete();

        return redirect()->route('admin.teachers.index')->with('success', 'Enseignant supprimé avec succès');
    }
}
