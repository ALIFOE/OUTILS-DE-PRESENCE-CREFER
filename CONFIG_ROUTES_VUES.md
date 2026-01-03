# Configuration des Routes pour les Vues

Ajoutez le code suivant à `/routes/web.php` pour enregistrer toutes les routes des vues créées :

```php
<?php

use Illuminate\Support\Facades\Route;

// ... autres imports ...

Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // ============ RESSOURCES PRINCIPALES ============

    // Cycles d'études
    Route::resource('cycles', \App\Http\Controllers\CycleController::class);

    // Salles de classe
    Route::resource('classrooms', \App\Http\Controllers\ClassroomController::class);

    // Créneaux horaires
    Route::resource('hours', \App\Http\Controllers\HourController::class);

    // Années académiques
    Route::resource('academic-years', \App\Http\Controllers\AcademicYearController::class);

    // Profils (Étudiants, Professeurs, Admin)
    Route::resource('profiles', \App\Http\Controllers\ProfileController::class);

    // Cours
    Route::resource('courses', \App\Http\Controllers\CourseController::class);

    // Pratiques (TP)
    Route::resource('practices', \App\Http\Controllers\PracticeController::class);

    // Stages
    Route::resource('internships', \App\Http\Controllers\InternshipController::class);

    // Permissions d'absence
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class);

    // Produits/Ressources
    Route::resource('products', \App\Http\Controllers\ProductController::class);

    // Paramètres système
    Route::resource('settings', \App\Http\Controllers\SettingController::class)->except(['show', 'destroy']);

    // ============ ENTITÉS CONNEXES ============

    // Inscriptions (Profil-Année Académique)
    Route::resource('profile-academic-years', \App\Http\Controllers\ProfileAcademicYearController::class);

    // Présences
    Route::resource('attendances', \App\Http\Controllers\AttendanceController::class);

    // Événements étudiants
    Route::resource('student-events', \App\Http\Controllers\StudentEventController::class);

    // Séances de classe
    Route::resource('class-sessions', \App\Http\Controllers\ClassSessionController::class);

    // Étudiants (vue alternative si différente de profiles)
    Route::resource('students', \App\Http\Controllers\StudentController::class);

    // ============ ROUTES SUPPLÉMENTAIRES (Si nécessaires) ============

    // Cours avec séances imbriquées (exemple)
    // Route::get('/courses/{course}/sessions', [\App\Http\Controllers\ClassSessionController::class, 'byCourse'])->name('courses.sessions');

    // Présences par cours
    // Route::get('/courses/{course}/attendances', [\App\Http\Controllers\AttendanceController::class, 'byCourse'])->name('courses.attendances');

});

// ============ ROUTES PUBLIQUES ============

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ... authentification et autres routes publiques ...
```

---

## Commande pour Vérifier les Routes

Après avoir ajouté les routes, vérifiez-les avec :

```bash
php artisan route:list
```

Vous devriez voir environ 100+ routes RESTful listées.

---

## Structure des Contrôleurs à Créer

Chaque contrôleur doit suivre ce pattern :

```php
<?php

namespace App\Http\Controllers;

use App\Models\ModelName;
use Illuminate\Http\Request;

class ModelNameController extends Controller
{
    // GET /models
    public function index()
    {
        $models = ModelName::all();
        return view('model-names.index', compact('models'));
    }

    // GET /models/create
    public function create()
    {
        // Charger les relations nécessaires
        $cycles = Cycle::all(); // si FK
        return view('model-names.create', compact('cycles'));
    }

    // POST /models
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_name' => 'required|string|max:255',
            // ... autres validations ...
        ]);
        
        ModelName::create($validated);
        
        return redirect()->route('model-names.index')
            ->with('success', 'Créé avec succès');
    }

    // GET /models/{id}
    public function show(ModelName $modelName)
    {
        return view('model-names.show', compact('modelName'));
    }

    // GET /models/{id}/edit
    public function edit(ModelName $modelName)
    {
        $cycles = Cycle::all();
        return view('model-names.edit', compact('modelName', 'cycles'));
    }

    // PUT/PATCH /models/{id}
    public function update(Request $request, ModelName $modelName)
    {
        $validated = $request->validate([
            // ... validations ...
        ]);
        
        $modelName->update($validated);
        
        return redirect()->route('model-names.show', $modelName)
            ->with('success', 'Modifié avec succès');
    }

    // DELETE /models/{id}
    public function destroy(ModelName $modelName)
    {
        $modelName->delete();
        
        return redirect()->route('model-names.index')
            ->with('success', 'Supprimé avec succès');
    }
}
```

---

## Ordre Recommandé de Création des Contrôleurs

1. **Contrôleurs de base** (sans FK):
   - CycleController
   - ClassroomController
   - HourController
   - SettingController

2. **Contrôleurs simples** (1-2 FK):
   - AcademicYearController
   - ProductController
   - PermissionController
   - PracticeController
   - InternshipController

3. **Contrôleurs complexes** (multiples FK):
   - ProfileController (2 FK: cycle, classroom)
   - AttendanceController (4 FK)
   - StudentEventController
   - ClassSessionController

4. **Contrôleurs avancés**:
   - ProfileAcademicYearController (multi-FK)
   - CourseController (si pas encore fait)
   - StudentController (alias de Profile)

---

## Notes Importantes

### Relations à Charger dans les Vues

**En `create()`:**
```php
$cycles = Cycle::all();
$classrooms = Classroom::all();
return view('profiles.create', compact('cycles', 'classrooms'));
```

**En `edit()`:**
```php
$cycles = Cycle::all();
$classrooms = Classroom::all();
return view('profiles.edit', compact('profile', 'cycles', 'classrooms'));
```

**En `show()`:**
Aucune relation supplémentaire n'est nécessaire si les relations sont lazy loaded.

### Validations Recommandées

```php
$request->validate([
    'name' => 'required|string|max:255|unique:table_name,name,' . $id,
    'start_date' => 'required|date',
    'end_date' => 'required|date|after:start_date',
    'status' => 'in:pending,active,completed',
    'cycle_id' => 'required|exists:st_cycles,id',
]);
```

### Soft Deletes

Si le modèle utilise `SoftDeletes`, les suppressions soft sont automatiques.
Pour restaurer :
```php
ModelName::onlyTrashed()->restore();
```

---

## Test de Fonctionnement

Après création de tous les contrôleurs et routes :

```bash
# Vérifier les routes
php artisan route:list

# Tester une route spécifique
php artisan route:list --name=cycles

# Générer les URL
php artisan tinker
>>> route('cycles.index')
>>> route('cycles.create')
```

---

## Prochaines Étapes

1. ✅ Vues créées
2. ⏳ Créer les Contrôleurs (15 fichiers)
3. ⏳ Enregistrer les Routes
4. ⏳ Implémenter les Modèles avec relations
5. ⏳ Ajouter les validations
6. ⏳ Tester chaque CRUD
7. ⏳ Intégrer au Dashboard
8. ⏳ Ajouter les permissions/autorisations
