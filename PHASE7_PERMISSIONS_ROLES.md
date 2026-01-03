# Phase 7 : Permissions & Rôles (RBAC)

## 📋 Vue d'ensemble

Phase 7 implémente un système complet de **contrôle d'accès basé sur les rôles (RBAC)** pour sécuriser l'application. Ce système gère :

- **Policies Laravel** : Autorisations granulaires par modèle
- **Gates** : Vérifications d'autorisation réutilisables
- **Middleware** : Protection des routes par rôle
- **Tests** : Validation complète des permissions

## 🏗️ Architecture RBAC

### Rôles Disponibles

L'application supporte **3 rôles principaux** :

```
├── Admin (Administrateur)
│   ├── Accès complet à tous les modules
│   ├── Gestion des utilisateurs (Admins, Enseignants, Étudiants)
│   ├── Gestion des ressources académiques
│   └── Configuration du système
│
├── Teacher (Enseignant)
│   ├── Gestion des ses cours
│   ├── Gestion des sessions de cours
│   ├── Enregistrement des présences
│   └── Consultation des rapports
│
└── Student (Étudiant)
    ├── Consultation des profils personnels
    ├── Consultation des cours
    ├── Consultation des présences
    └── Lecture du tableau de bord
```

## 📦 Composants Implémentés

### 1. Policies Laravel (6 fichiers)

Les Policies définissent les autorisations pour chaque modèle.

#### UserPolicy (`app/Policies/UserPolicy.php`)
- **Gère** : Autorisations pour User
- **Méthodes** : viewAny, view, create, update, delete, restore, forceDelete

**Logique d'autorisation** :
```php
// Admin peut gérer tous les utilisateurs
if ($user->role === 'admin') {
    return true;
}

// Les utilisateurs peuvent gérer leur propre profil
if ($model->id === $user->id) {
    return true;
}

return false;
```

#### ProfilePolicy (`app/Policies/ProfilePolicy.php`)
- **Gère** : Autorisations pour les profils étudiants
- **Méthodes** : viewAny, view, create, update, delete, restore, forceDelete

**Logique d'autorisation** :
```php
// Admin : accès complet
if ($user->role === 'admin') {
    return true;
}

// Enseignants : peuvent voir tous les profils
if ($user->role === 'teacher') {
    return in_array($method, ['viewAny', 'view']);
}

// Étudiants : peuvent voir seulement leur profil
if ($user->role === 'student') {
    return $model->user_id === $user->id;
}
```

#### CoursePolicy (`app/Policies/CoursePolicy.php`)
- **Gère** : Autorisations pour les cours
- **Méthodes** : viewAny, view, create, update, delete, restore, forceDelete, manageSessions

**Logique d'autorisation** :
```php
// Tous les utilisateurs authentifiés peuvent voir les cours
if (in_array($method, ['viewAny', 'view'])) {
    return true;
}

// Admin et enseignants peuvent créer des cours
if (in_array($method, ['create'])) {
    return in_array($user->role, ['admin', 'teacher']);
}

// Seuls les admins et l'enseignant responsable peuvent modifier
if (in_array($method, ['update', 'delete', 'manageSessions'])) {
    if ($user->role === 'admin') {
        return true;
    }
    
    if ($user->role === 'teacher') {
        return $model->teachers()->where('user_id', $user->id)->exists();
    }
}
```

#### ClassSessionPolicy (`app/Policies/ClassSessionPolicy.php`)
- **Gère** : Autorisations pour les sessions de cours
- **Méthodes** : viewAny, view, create, update, delete, manageAttendance

#### AttendancePolicy (`app/Policies/AttendancePolicy.php`)
- **Gère** : Autorisations pour les présences
- **Méthodes** : viewAny, view, create, update, delete

**Logique spéciale** :
```php
// Enseignants : gèrent les présences de leurs cours
// Étudiants : voient seulement leurs présences
if ($user->role === 'student') {
    return $model->student_id === $user->id;
}
```

#### GeneralPolicy (`app/Policies/GeneralPolicy.php`)
- **Gère** : Autorisations pour 11 modèles sans policies spécifiques
- **Modèles** : Classroom, Cycle, Hour, StudentEvent, Practice, Internship, AcademicYear, Setting, Product, Permission, ProfileAcademicYear

**Logique** :
```php
// Admin et enseignants : peuvent voir
// Admin seulement : peuvent créer/modifier/supprimer
if (in_array($method, ['viewAny', 'view'])) {
    return in_array($user->role, ['admin', 'teacher']);
}

if (in_array($method, ['create', 'update', 'delete'])) {
    return $user->role === 'admin';
}
```

### 2. Gates (AuthServiceProvider)

Les Gates fournissent des vérifications d'autorisation réutilisables globales.

**Fichier** : `app/Providers/AuthServiceProvider.php`

#### Gates de Rôle
```php
// Vérifier si utilisateur est admin
Gate::define('isAdmin', function (User $user) {
    return $user->role === 'admin';
});

// Vérifier si utilisateur est enseignant
Gate::define('isTeacher', function (User $user) {
    return $user->role === 'teacher';
});

// Vérifier si utilisateur est étudiant
Gate::define('isStudent', function (User $user) {
    return $user->role === 'student';
});

// Vérifier si utilisateur est admin ou enseignant
Gate::define('isTeacherOrAdmin', function (User $user) {
    return in_array($user->role, ['admin', 'teacher']);
});
```

#### Gates Administrateur
```php
Gate::define('manageUsers', function (User $user) {
    return $user->role === 'admin';
});

Gate::define('manageCourses', function (User $user) {
    return $user->role === 'admin';
});

Gate::define('manageClassrooms', function (User $user) {
    return $user->role === 'admin';
});

// ... et plus
```

#### Gates Enseignant
```php
Gate::define('recordAttendance', function (User $user) {
    return in_array($user->role, ['admin', 'teacher']);
});

Gate::define('viewReports', function (User $user) {
    return in_array($user->role, ['admin', 'teacher']);
});

Gate::define('manageSessions', function (User $user) {
    return in_array($user->role, ['admin', 'teacher']);
});
```

#### Gates Étudiant
```php
Gate::define('viewOwnAttendance', function (User $user) {
    return $user->role === 'student';
});

Gate::define('viewOwnProfile', function (User $user) {
    return $user->role === 'student';
});

Gate::define('viewDashboard', function (User $user) {
    return true; // Tous les utilisateurs
});
```

### 3. Middleware (3 fichiers)

Les Middleware protègent les routes en fonction des rôles.

#### AdminMiddleware (`app/Http/Middleware/AdminMiddleware.php`)
```php
/**
 * Restrict access to admin users only
 */
public function handle(Request $request, Closure $next): Response
{
    if (!$request->user()) {
        return redirect('login');
    }

    if ($request->user()->role !== 'admin') {
        abort(403, 'Unauthorized. Admin access required.');
    }

    return $next($request);
}
```

**Utilisation dans les routes** :
```php
Route::middleware('admin')->group(function () {
    Route::get('/admin/users', [...]);
});
```

#### TeacherMiddleware (`app/Http/Middleware/TeacherMiddleware.php`)
```php
/**
 * Restrict access to teachers and admins
 */
public function handle(Request $request, Closure $next): Response
{
    if (!$request->user()) {
        return redirect('login');
    }

    if (!in_array($request->user()->role, ['admin', 'teacher'])) {
        abort(403, 'Unauthorized. Teacher access required.');
    }

    return $next($request);
}
```

**Utilisation dans les routes** :
```php
Route::middleware('teacher')->group(function () {
    Route::get('/teacher/courses', [...]);
});
```

#### RoleMiddleware (`app/Http/Middleware/RoleMiddleware.php`)
```php
/**
 * Restrict access to specific roles (flexible)
 */
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!$request->user()) {
        return redirect('login');
    }

    if (!in_array($request->user()->role, $roles)) {
        abort(403, 'Unauthorized. Required role: ' . implode(', ', $roles));
    }

    return $next($request);
}
```

**Utilisation dans les routes** :
```php
Route::middleware('role:admin,teacher')->group(function () {
    Route::get('/restricted', [...]);
});
```

### 4. Registration dans Kernel.php

**Fichier** : `app/Http/Kernel.php`

```php
protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
    'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
    'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
    'can' => \Illuminate\Auth\Middleware\Authorize::class,
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'teacher' => \App\Http\Middleware\TeacherMiddleware::class,
    'role' => \App\Http\Middleware\RoleMiddleware::class,
    'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
    'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
    'signed' => \App\Http\Middleware\ValidateSignature::class,
    'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
];
```

## 🔐 Utilisation dans le Code

### 1. Utilisation dans les Routes

```php
// Protéger par rôle admin
Route::middleware('admin')->group(function () {
    Route::get('/admin/users', [AdminController::class, 'users']);
});

// Protéger par rôle enseignant (admin + teacher)
Route::middleware('teacher')->group(function () {
    Route::get('/teacher/courses', [TeacherController::class, 'courses']);
});

// Rôles flexibles
Route::middleware('role:admin,teacher')->group(function () {
    Route::get('/management', [ManagementController::class, 'index']);
});

// Authentification simple
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
```

### 2. Utilisation dans les Contrôleurs

```php
namespace App\Http\Controllers;

class CourseController extends Controller
{
    /**
     * Vérifier la permission avant d'afficher
     */
    public function show(Course $course)
    {
        $this->authorize('view', $course);
        // Le code continue si autorisé, sinon lance AuthorizationException
        
        return view('courses.show', ['course' => $course]);
    }

    /**
     * Vérifier la permission avant de modifier
     */
    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $course->update($request->validated());
        
        return redirect()->route('courses.show', $course);
    }

    /**
     * Utiliser les Gates
     */
    public function create()
    {
        if (!auth()->user()->can('manageCourses')) {
            abort(403, 'Unauthorized');
        }
        
        return view('courses.create');
    }
}
```

### 3. Utilisation dans les Vues (Blade)

```blade
<!-- Afficher seulement pour les admins -->
@can('isAdmin')
    <a href="{{ route('admin.users') }}">Gérer utilisateurs</a>
@endcan

<!-- Afficher seulement pour les enseignants et admins -->
@can('isTeacherOrAdmin')
    <a href="{{ route('teacher.courses') }}">Mes cours</a>
@endcan

<!-- Afficher seulement pour les étudiants -->
@can('isStudent')
    <a href="{{ route('student.dashboard') }}">Mon tableau de bord</a>
@endcan

<!-- Afficher pour les utilisateurs autorisés à modifier -->
@can('update', $course)
    <a href="{{ route('courses.edit', $course) }}">Modifier</a>
@endcan

<!-- Afficher avec cannot (inverse) -->
@cannot('delete', $course)
    <p>Vous n'avez pas la permission de supprimer</p>
@endcannot

<!-- Afficher pour plusieurs permissions -->
@canany(['update', 'delete'], $course)
    <div class="action-buttons">
        <!-- ... -->
    </div>
@endcanany
```

### 4. Utilisation dans les Requêtes de Validation

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Autoriser l'utilisateur ?
     */
    public function authorize(): bool
    {
        return auth()->user()->can('create', \App\Models\Course::class);
    }

    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ];
    }
}
```

## 🧪 Tests

### Tests de Policies

**Fichier** : `tests/Feature/Policies/PolicyTest.php`

```php
// Tester les permissions
public function test_admin_can_view_any_profile(): void
{
    $this->assertTrue($this->admin->can('view', $this->profile));
}

public function test_student_can_only_view_own_profile(): void
{
    $this->assertTrue($this->student->can('view', $this->profile));
    $this->assertFalse($this->student->can('view', $otherProfile));
}

public function test_teacher_can_manage_own_course(): void
{
    $this->assertTrue($this->teacher->can('update', $this->course));
}
```

### Tests d'Autorisation des Routes

**Fichier** : `tests/Feature/Authorization/AuthorizationTest.php`

```php
// Tester les routes
public function test_admin_middleware_allows_only_admins(): void
{
    $this->actingAs($this->admin)->get('/admin/admins')->assertOk();
    $this->actingAs($this->teacher)->get('/admin/admins')->assertStatus(403);
}

public function test_teacher_middleware_allows_teachers_and_admins(): void
{
    $this->actingAs($this->admin)->get('/teacher/dashboard')->assertOk();
    $this->actingAs($this->teacher)->get('/teacher/dashboard')->assertOk();
    $this->actingAs($this->student)->get('/teacher/dashboard')->assertStatus(403);
}
```

### Tests de Middleware

**Fichier** : `tests/Feature/Authorization/MiddlewareTest.php`

```php
// Tester les middlewares
public function test_admin_middleware_blocks_non_admin(): void
{
    $this->actingAs($this->teacher)->get('/admin/admins')->assertStatus(403);
}

public function test_teacher_middleware_allows_admin_and_teacher(): void
{
    $this->actingAs($this->teacher)->get('/teacher/dashboard')->assertOk();
}
```

## 🚀 Exécuter les Tests

```bash
# Tous les tests de Phase 7
php artisan test tests/Feature/Policies/ tests/Feature/Authorization/

# Tests de Policies
php artisan test tests/Feature/Policies/PolicyTest.php

# Tests d'Autorisation
php artisan test tests/Feature/Authorization/AuthorizationTest.php

# Tests de Middleware
php artisan test tests/Feature/Authorization/MiddlewareTest.php

# Avec couverture
php artisan test --coverage tests/Feature/Policies/ tests/Feature/Authorization/
```

## 📋 Checklist d'Implémentation

Phase 7 Permissions & Rôles :

- ✅ **Policies Créées**
  - ✅ UserPolicy
  - ✅ ProfilePolicy
  - ✅ CoursePolicy
  - ✅ ClassSessionPolicy
  - ✅ AttendancePolicy
  - ✅ GeneralPolicy (pour 11 modèles)

- ✅ **Gates Implémentés**
  - ✅ Gates de rôle (isAdmin, isTeacher, isStudent, isTeacherOrAdmin)
  - ✅ Gates administrateur (6)
  - ✅ Gates enseignant (3)
  - ✅ Gates étudiant (3)

- ✅ **Middleware Créés**
  - ✅ AdminMiddleware
  - ✅ TeacherMiddleware
  - ✅ RoleMiddleware

- ✅ **Middleware Enregistrés**
  - ✅ Enregistrement dans Kernel.php
  - ✅ Disponibles sur les routes

- ✅ **Tests Créés**
  - ✅ PolicyTest (16 tests)
  - ✅ AuthorizationTest (11 tests)
  - ✅ MiddlewareTest (8 tests)

- ⏳ **Intégration Complète**
  - ⏳ Routes protégées avec @can/@cannot
  - ⏳ Validation des requêtes
  - ⏳ Rapports d'erreurs

## 🔍 Résolution des Problèmes

### Problème : "Route not found" avec middleware
**Solution** : Vérifier que le middleware est enregistré dans Kernel.php

### Problème : "Unauthorized" erroné
**Solution** : Vérifier la logique dans la Policy ou le Gate

### Problème : Tests échouent
**Solution** : S'assurer que RefreshDatabase est utilisé, les données de test sont créées

### Problème : @can ne fonctionne pas dans Blade
**Solution** : Vérifier que auth() est disponible, que la Policy/Gate est enregistrée

## 📊 Modèles Couverts par Policies

| Modèle | Policy | Méthodes |
|--------|--------|----------|
| User | UserPolicy | 7 |
| Profile | ProfilePolicy | 7 |
| Course | CoursePolicy | 8 |
| ClassSession | ClassSessionPolicy | 6 |
| Attendance | AttendancePolicy | 5 |
| Classroom | GeneralPolicy | 7 |
| Cycle | GeneralPolicy | 7 |
| Hour | GeneralPolicy | 7 |
| StudentEvent | GeneralPolicy | 7 |
| Practice | GeneralPolicy | 7 |
| Internship | GeneralPolicy | 7 |
| AcademicYear | GeneralPolicy | 7 |
| Setting | GeneralPolicy | 7 |
| Product | GeneralPolicy | 7 |
| Permission | GeneralPolicy | 7 |
| ProfileAcademicYear | GeneralPolicy | 7 |

**Total** : 16 modèles, 6 policies, 110+ lignes de code RBAC

## 🎯 Prochaines Étapes

Phase 8 : Production & Déploiement
- Configuration pour production
- HTTPS et certificats SSL
- Optimisations de performance
- Tests de charge
- Déploiement
