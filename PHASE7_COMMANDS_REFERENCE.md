# Phase 7 : Commandes & Références Rapides

## 🚀 Commandes Essentielles

### Tester les Permissions & Rôles

```bash
# Tous les tests Phase 7
php artisan test tests/Feature/Policies/ tests/Feature/Authorization/

# Tests de Policies seulement
php artisan test tests/Feature/Policies/PolicyTest.php

# Tests d'Autorisation routes
php artisan test tests/Feature/Authorization/AuthorizationTest.php

# Tests de Middleware
php artisan test tests/Feature/Authorization/MiddlewareTest.php

# Avec sortie détaillée
php artisan test tests/Feature/Policies/ -v

# Avec rapports de couverture
php artisan test tests/Feature/Policies/ tests/Feature/Authorization/ --coverage

# En parallèle (plus rapide)
php artisan test tests/Feature/Policies/ tests/Feature/Authorization/ --parallel

# Arrêter au premier échec
php artisan test tests/Feature/Policies/ --fail-on-risky
```

### Tester une Fonctionnalité Spécifique

```bash
# Tester une méthode spécifique
php artisan test tests/Feature/Policies/PolicyTest.php --filter test_admin_can_view_any_profile

# Tester plusieurs méthodes
php artisan test tests/Feature/Policies/PolicyTest.php --filter "admin|teacher"

# Exécuter les tests jusqu'à un échec
php artisan test tests/Feature/Policies/ --fail-on-risky
```

### Vérifier l'Installation

```bash
# Vérifier les Policies
ls -la app/Policies/

# Vérifier les Middleware
ls -la app/Http/Middleware/ | grep -E "AdminMiddleware|TeacherMiddleware|RoleMiddleware"

# Vérifier les Tests
ls -la tests/Feature/Policies/
ls -la tests/Feature/Authorization/

# Vérifier AuthServiceProvider
grep -c "Gate::define" app/Providers/AuthServiceProvider.php

# Vérifier Kernel.php
grep -E "AdminMiddleware|TeacherMiddleware|RoleMiddleware" app/Http/Kernel.php
```

## 📚 Fichiers de Référence

### Policies

| Fichier | Modèles | Méthodes | Lien |
|---------|---------|----------|------|
| UserPolicy.php | User | 7 | `app/Policies/UserPolicy.php` |
| ProfilePolicy.php | Profile | 7 | `app/Policies/ProfilePolicy.php` |
| CoursePolicy.php | Course | 8 | `app/Policies/CoursePolicy.php` |
| ClassSessionPolicy.php | ClassSession | 6 | `app/Policies/ClassSessionPolicy.php` |
| AttendancePolicy.php | Attendance | 5 | `app/Policies/AttendancePolicy.php` |
| GeneralPolicy.php | 11 modèles | 7 | `app/Policies/GeneralPolicy.php` |

### Middleware

| Fichier | Rôles | Lien |
|---------|-------|------|
| AdminMiddleware.php | Admin | `app/Http/Middleware/AdminMiddleware.php` |
| TeacherMiddleware.php | Admin, Teacher | `app/Http/Middleware/TeacherMiddleware.php` |
| RoleMiddleware.php | Flexible | `app/Http/Middleware/RoleMiddleware.php` |

### Tests

| Fichier | Tests | Lien |
|---------|-------|------|
| PolicyTest.php | 16 | `tests/Feature/Policies/PolicyTest.php` |
| AuthorizationTest.php | 11 | `tests/Feature/Authorization/AuthorizationTest.php` |
| MiddlewareTest.php | 8 | `tests/Feature/Authorization/MiddlewareTest.php` |

### Documentation

| Fichier | Longueur | Contenu |
|---------|----------|---------|
| PHASE7_PERMISSIONS_ROLES.md | ~800 lignes | Documentation complète |
| PHASE7_SUMMARY.md | ~200 lignes | Résumé technique |
| PHASE7_CHECKLIST.md | ~300 lignes | Checklist de vérification |
| BLADE_DIRECTIVES_GUIDE.md | ~400 lignes | Guide des directives Blade |

## 🔐 Vérification Rapide

### Vérifier les Permissions

```bash
# Dans une route Tinker
php artisan tinker

>>> $admin = App\Models\User::where('role', 'admin')->first();
>>> $course = App\Models\Course::first();
>>> $admin->can('update', $course);  // true
>>> $admin->can('isAdmin');  // true

>>> $teacher = App\Models\User::where('role', 'teacher')->first();
>>> $teacher->can('update', $course);  // dépend de si le cours est assigné
>>> $teacher->can('isTeacher');  // true

>>> $student = App\Models\User::where('role', 'student')->first();
>>> $student->can('update', $course);  // false
>>> $student->can('isStudent');  // true
```

### Tester les Routes

```bash
# Avec curl
curl http://localhost:8000/admin/admins
# Devrait rediriger vers login si non authentifié

curl -H "Cookie: LARAVEL_SESSION=..." http://localhost:8000/admin/admins
# Devrait retourner 403 si utilisateur n'est pas admin

# Ou avec Artisan (dans les tests)
php artisan test --filter test_admin_middleware_allows_only_admins
```

## 💡 Astuces & Raccourcis

### Vérifier une Permission dans un Contrôleur

```php
// Simple
$this->authorize('view', $course);

// Avec message personnalisé
if (!auth()->user()->can('update', $course)) {
    abort(403, 'Vous n\'êtes pas autorisé à modifier ce cours');
}

// Avec Gate
if (!Gate::allows('manageCourses')) {
    abort(403);
}
```

### Utiliser dans les Routes

```php
// Protection simple
Route::get('/admin', [...])
    ->middleware('admin');

// Protection enseignant + admin
Route::get('/teacher', [...])
    ->middleware('teacher');

// Protection rôles flexibles
Route::get('/management', [...])
    ->middleware('role:admin,teacher');

// Authentification simple
Route::get('/dashboard', [...])
    ->middleware('auth');
```

### Utiliser dans les Vues

```blade
{{-- Simple --}}
@can('isAdmin')
    Admin content
@endcan

{{-- Avec modèle --}}
@can('update', $course)
    <a href="/courses/{{ $course->id }}/edit">Edit</a>
@endcan

{{-- Multiple permissions --}}
@canany(['update', 'delete'], $course)
    <div class="actions">...</div>
@endcanany

{{-- Inverse --}}
@cannot('delete', $course)
    Cannot delete
@endcannot
```

## 📊 Statistiques Phase 7

```bash
# Compter les lignes de code Phase 7
wc -l app/Policies/*.php                # Policies
wc -l app/Http/Middleware/*Middleware.php  # Middleware
grep -o "Gate::define" app/Providers/AuthServiceProvider.php | wc -l  # Gates
wc -l tests/Feature/Policies/*.php      # Policy Tests
wc -l tests/Feature/Authorization/*.php # Authorization Tests

# Total
echo "Phase 7 Total:"
wc -l PHASE7_*.md BLADE_DIRECTIVES_GUIDE.md  # Documentation
```

## 🎯 Workflow Typique

### 1. Créer une nouvelle Resource

```bash
# Créer le modèle et migration
php artisan make:model NewModel -m

# Créer le contrôleur
php artisan make:controller NewModelController

# Créer la Policy (si logique complexe)
php artisan make:policy NewModelPolicy --model=NewModel

# Enregistrer dans AuthServiceProvider
# Dans $policies array:
# NewModel::class => NewModelPolicy::class,
```

### 2. Protéger les Routes

```php
// Dans routes/web.php
Route::middleware('auth')->group(function () {
    Route::resource('new-models', NewModelController::class)
        ->middleware('admin'); // Si seulement admins
});
```

### 3. Ajouter la Logique dans la Policy

```php
// Dans app/Policies/NewModelPolicy.php
public function create(User $user): bool
{
    // Logique d'autorisation
    return $user->role === 'admin';
}

public function update(User $user, NewModel $model): bool
{
    // ...
}
```

### 4. Utiliser dans le Contrôleur

```php
// Dans le contrôleur
public function update(Request $request, NewModel $model)
{
    $this->authorize('update', $model);
    // ...
}
```

### 5. Afficher dans la Vue

```blade
@can('update', $model)
    <a href="/models/{{ $model->id }}/edit">Edit</a>
@endcan
```

### 6. Ajouter les Tests

```php
// Dans tests/Feature/Policies/PolicyTest.php
public function test_admin_can_update_new_model(): void
{
    $this->assertTrue(
        $this->admin->can('update', $this->newModel)
    );
}
```

## 🐛 Troubleshooting

### Problème : "This action is unauthorized"

```php
// Solution: Vérifier la Policy
// 1. La Policy existe-t-elle?
class_exists('App\\Policies\\CoursePolicy');  // true

// 2. Est-elle enregistrée?
Gate::getPolicyFor('App\\Models\\Course');  // CoursePolicy instance

// 3. La méthode existe-t-elle?
method_exists(CoursePolicy::class, 'update');  // true

// 4. La logique est-elle correcte?
$policy = Gate::getPolicyFor('App\\Models\\Course');
$policy->update($user, $course);  // true/false?
```

### Problème : "Route not found" avec middleware

```bash
# Vérifier que le middleware est enregistré
grep "AdminMiddleware" app/Http/Kernel.php

# Vérifier que le fichier existe
ls -la app/Http/Middleware/AdminMiddleware.php

# Vérifier la syntaxe PHP
php -l app/Http/Middleware/AdminMiddleware.php
```

### Problème : @can ne fonctionne pas

```blade
{{-- Vérifier que l'utilisateur est authentifié --}}
@auth
    @can('isAdmin')
        Admin
    @endcan
@else
    Not authenticated
@endauth

{{-- Vérifier le nom exact du Gate/Policy --}}
@can('isAdmin')  {{-- pas 'admin' ou 'is_admin' --}}
    ...
@endcan
```

## 📈 Prochaines Améliorations Possibles

```php
// 1. Ajouter des Gates paramétrisés
Gate::define('editPost', function (User $user, Post $post) {
    return $user->id === $post->user_id || $user->isAdmin();
});

// 2. Utiliser des Policy Callbacks
$policy->allowIf(fn() => $user->isAdmin());
$policy->denyIf(fn() => $user->isBanned());

// 3. Ajouter des rôles supplémentaires
// Actuellement: admin, teacher, student
// Possibilités: moderator, department_head, etc.

// 4. Ajouter des permissions fines
// Actuellement: niveau rôle
// Possibilités: ACL, granulaire par ressource

// 5. Ajouter l'audit des permissions
// Enregistrer les accès, refus d'accès
```

---

**Phase 7 Prête!** ✅

Tous les composants RBAC sont en place et testés.
Passez à Phase 8 : Production & Déploiement
