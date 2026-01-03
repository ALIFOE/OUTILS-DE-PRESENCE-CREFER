# Utilisation des Directives Blade pour RBAC

Guide complet pour utiliser les directives `@can`, `@cannot`, `@canany` dans les vues Blade pour affichage conditionnel basé sur les permissions.

## 📚 Table des Matières

1. Directives de base
2. Vérification de modèles
3. Exemples pratiques
4. Bonnes pratiques

---

## 1. Directives de Base

### @can - Afficher si autorisé

```blade
@can('isAdmin')
    <div class="admin-section">
        <h2>Section Administration</h2>
        <p>Contenu visible seulement par les admins</p>
    </div>
@endcan
```

**Usage** :
- Vérifie la permission donnée
- Affiche le contenu si autorisé
- Cache le contenu si non autorisé

### @cannot - Afficher si NON autorisé

```blade
@cannot('isAdmin')
    <p>Vous ne disposez pas des droits administrateur</p>
@endcannot
```

**Usage** :
- Inverse de @can
- Affiche si NON autorisé
- Utile pour afficher des messages

### @canany - Afficher si AU MOINS une permission

```blade
@canany(['isAdmin', 'isTeacher'])
    <div class="management-panel">
        <h3>Panneau de Gestion</h3>
        <!-- Contenu visible pour admin OU enseignant -->
    </div>
@endcanany
```

**Usage** :
- Multiple permissions (OR logic)
- Affiche si AU MOINS une permission est vraie

---

## 2. Vérification de Modèles

### Vérifier une action sur un modèle

```blade
<!-- Modifier un cours (Policy check) -->
@can('update', $course)
    <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
        Modifier
    </a>
@endcan

<!-- Supprimer un cours -->
@can('delete', $course)
    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
@endcan
```

### Vérifier multiple actions

```blade
@canany(['update', 'delete'], $course)
    <div class="action-buttons">
        @can('update', $course)
            <a href="/courses/{{ $course->id }}/edit">Modifier</a>
        @endcan
        
        @can('delete', $course)
            <a href="/courses/{{ $course->id }}/delete">Supprimer</a>
        @endcan
    </div>
@endcanany
```

### Afficher si NOT autorisé

```blade
@cannot('delete', $attendance)
    <p class="text-muted">Vous ne pouvez pas supprimer cette présence</p>
@endcannot
```

---

## 3. Exemples Pratiques

### 3.1 Dashboard avec Contenu Spécifique par Rôle

```blade
<!-- resources/views/dashboard.blade.php -->

<div class="container">
    <h1>Tableau de Bord</h1>
    
    <!-- Section Admin -->
    @can('isAdmin')
    <div class="admin-section">
        <h2>Gestion Administrateur</h2>
        <div class="row">
            <div class="col-md-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                    Gérer Utilisateurs
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.courses.index') }}" class="btn btn-primary">
                    Gérer Cours
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.settings.index') }}" class="btn btn-primary">
                    Configuration
                </a>
            </div>
        </div>
    </div>
    @endcan
    
    <!-- Section Enseignant -->
    @can('isTeacher')
    <div class="teacher-section">
        <h2>Gestion Pédagogique</h2>
        <div class="row">
            <div class="col-md-6">
                <a href="{{ route('teacher.courses') }}" class="btn btn-info">
                    Mes Cours
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('teacher.attendance') }}" class="btn btn-info">
                    Présences
                </a>
            </div>
        </div>
    </div>
    @endcan
    
    <!-- Section Étudiant -->
    @can('isStudent')
    <div class="student-section">
        <h2>Espace Étudiant</h2>
        <div class="row">
            <div class="col-md-6">
                <a href="{{ route('courses.index') }}" class="btn btn-success">
                    Mes Cours
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('attendance.student-report') }}" class="btn btn-success">
                    Mes Présences
                </a>
            </div>
        </div>
    </div>
    @endcan
</div>
```

### 3.2 Liste des Cours avec Actions Conditionnelles

```blade
<!-- resources/views/courses/index.blade.php -->

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Enseignant</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->name }}</td>
            <td>{{ $course->teacher->name }}</td>
            <td>
                <!-- Voir le cours (tous) -->
                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">
                    Voir
                </a>
                
                <!-- Modifier (seulement autorisés) -->
                @can('update', $course)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-primary">
                    Modifier
                </a>
                @endcan
                
                <!-- Gérer Sessions (enseignants et admins) -->
                @can('manageSessions', $course)
                <a href="{{ route('courses.sessions', $course) }}" class="btn btn-sm btn-warning">
                    Sessions
                </a>
                @endcan
                
                <!-- Supprimer (seulement autorisés) -->
                @can('delete', $course)
                <form action="{{ route('courses.destroy', $course) }}" method="POST" 
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Confirmer la suppression?')">
                        Supprimer
                    </button>
                </form>
                @endcan
                
                <!-- Message si pas d'actions autorisées -->
                @if(!auth()->user()->can('update', $course) && 
                    !auth()->user()->can('delete', $course))
                    <span class="text-muted">Pas d'actions disponibles</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
```

### 3.3 Navigation Basée sur les Rôles

```blade
<!-- resources/views/layouts/navigation.blade.php -->

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="/">GESTION ÉTUDIANTS</a>
        
        <button class="navbar-toggler" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <!-- Lien Dashboard (tous) -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        Tableau de Bord
                    </a>
                </li>
                
                <!-- Liens Admin -->
                @can('isAdmin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Administration
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.admins.index') }}">
                            Admins
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.teachers.index') }}">
                            Enseignants
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}">
                            Paramètres
                        </a></li>
                    </ul>
                </li>
                @endcan
                
                <!-- Liens Enseignant -->
                @can('isTeacher')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('teacher.courses') }}">
                        Mes Cours
                    </a>
                </li>
                @endcan
                
                <!-- Liens Étudiant -->
                @can('isStudent')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('courses.index') }}">
                        Cours
                    </a>
                </li>
                @endcan
                
                <!-- Profil (tous) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            Mon Profil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
```

### 3.4 Formulaire avec Champs Conditionnels

```blade
<!-- resources/views/profiles/form.blade.php -->

<form action="{{ route('profiles.update', $profile) }}" method="POST">
    @csrf
    @method('PUT')
    
    <!-- Champs toujours visibles -->
    <div class="form-group mb-3">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" 
               name="email" value="{{ old('email', $profile->email) }}"
               @cannot('update', $profile) disabled @endcannot>
    </div>
    
    <!-- Champs pour les admins seulement -->
    @can('isAdmin')
    <div class="form-group mb-3">
        <label for="role">Rôle</label>
        <select class="form-control" id="role" name="role">
            <option value="student" {{ $profile->user->role === 'student' ? 'selected' : '' }}>
                Étudiant
            </option>
            <option value="teacher" {{ $profile->user->role === 'teacher' ? 'selected' : '' }}>
                Enseignant
            </option>
            <option value="admin" {{ $profile->user->role === 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
    </div>
    @endcan
    
    <!-- Boutons conditionnels -->
    <div class="form-group">
        @can('update', $profile)
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        @endcan
        
        @can('delete', $profile)
            <a href="{{ route('profiles.destroy', $profile) }}" class="btn btn-danger"
               onclick="return confirm('Êtes-vous sûr?')">
                Supprimer
            </a>
        @endcan
        
        <a href="{{ route('profiles.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
```

### 3.5 Badge d'État avec Permissions

```blade
<!-- resources/views/attendance/index.blade.php -->

<div class="attendance-list">
    @foreach($attendances as $attendance)
    <div class="attendance-card mb-3 p-3 border">
        <div class="row align-items-center">
            <div class="col">
                <h5>{{ $attendance->student->name }}</h5>
                <small class="text-muted">{{ $attendance->classSession->name }}</small>
            </div>
            
            <div class="col-auto">
                <!-- Badge état -->
                @if($attendance->present)
                    <span class="badge bg-success">Présent</span>
                @else
                    <span class="badge bg-danger">Absent</span>
                @endif
            </div>
            
            <div class="col-auto">
                <!-- Actions -->
                @can('update', $attendance)
                <a href="{{ route('attendance.edit', $attendance) }}" class="btn btn-sm btn-primary">
                    Modifier
                </a>
                @endcan
                
                @can('delete', $attendance)
                <form action="{{ route('attendance.destroy', $attendance) }}" 
                      method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
                @endcan
            </div>
        </div>
    </div>
    @endforeach
</div>
```

---

## 4. Bonnes Pratiques

### ✅ À Faire

```blade
<!-- ✅ Vérifier sur modèle avec instance -->
@can('update', $course)
    <button>Modifier</button>
@endcan

<!-- ✅ Vérifier multiple permissions -->
@canany(['update', 'delete'], $course)
    <div class="actions">...</div>
@endcanany

<!-- ✅ Utiliser dans les templates imbriquées -->
@can('isAdmin')
    @include('admin.panel')
@endcan

<!-- ✅ Combiner avec d'autres directives -->
@auth
    @can('isTeacher')
        <div>...</div>
    @endcan
@endauth
```

### ❌ À Éviter

```blade
<!-- ❌ Vérifier sur classe sans instance -->
@can('update', 'Course')  <!-- Incorrect -->
    <button>Modifier</button>
@endcan

<!-- ❌ Logique métier dans les vues -->
@if($user->role === 'admin')  <!-- Utiliser @can à la place -->
    <div>...</div>
@endif

<!-- ❌ Permissions client-side -->
<!-- Ne pas se fier seulement aux vues, toujours vérifier côté serveur -->

<!-- ❌ Dupliquer les vérifications -->
@can('isAdmin')
    <!-- Ne pas répéter le même code plusieurs fois -->
@endcan
```

### Performance

```blade
<!-- Pour les listes larges, pré-charger les permissions -->
@foreach($courses as $course)
    <!-- Sera appelé pour chaque cours -->
    @can('update', $course)
        <!-- À optimiser si possible -->
    @endcan
@endforeach

<!-- Alternative: Charger une seule fois les permissions -->
@php
    $userPermissions = [
        'canUpdateCourses' => auth()->user()->can('update', Course::class),
        'canDeleteCourses' => auth()->user()->can('delete', Course::class),
    ];
@endphp

@foreach($courses as $course)
    @if($userPermissions['canUpdateCourses'])
        <!-- Utiliser la variable pré-calculée -->
    @endif
@endforeach
```

---

## 📝 Résumé

| Directive | Usage | Exemple |
|-----------|-------|---------|
| `@can()` | Afficher si autorisé | `@can('isAdmin')` |
| `@cannot()` | Afficher si NON autorisé | `@cannot('delete', $course)` |
| `@canany()` | Afficher si AU MOINS une permission | `@canany(['edit', 'delete'])` |

Toujours préférer les directives Blade à la vérification manuelle des rôles dans les vues !
