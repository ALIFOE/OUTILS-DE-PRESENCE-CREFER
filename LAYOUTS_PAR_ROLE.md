# 📋 Système de Layouts par Rôle

## Vue d'ensemble

Le système utilise des layouts distincts pour chaque rôle d'utilisateur:
- **Admin**: `layouts.admin` - Couleur: Bleu foncé (#1a3a52)
- **Teacher**: `layouts.teacher` - Couleur: Vert (#2d5016)
- **Student**: `layouts.student` - Couleur: Bleu (#1a3f7f)

## Architecture

### 1. Layouts
- `resources/views/layouts/admin.blade.php` - Layout administrateur
- `resources/views/layouts/teacher.blade.php` - Layout enseignant
- `resources/views/layouts/student.blade.php` - Layout étudiant
- `resources/views/layouts/app.blade.php` - Layout par défaut

### 2. Composants Navbar
- `resources/views/components/navbar-admin.blade.php`
- `resources/views/components/navbar-teacher.blade.php`
- `resources/views/components/navbar-student.blade.php`

### 3. Helper
- `app/Helpers/LayoutHelper.php` - Détermine le layout basé sur le rôle

### 4. Dashboards
Chaque rôle a son propre dashboard:
- `dashboard.admin` → `layouts.admin`
- `dashboard.teacher` → `layouts.teacher`
- `dashboard.student` → `layouts.student`

## Caractéristiques par Rôle

### 👨‍💼 Administrateur
**Couleur**: Bleu foncé + Rouge accent
**Icône**: Shield Check
**Menu Gestion**:
- Tableau de Bord
- Administrateurs
- Enseignants
- Étudiants
- Cours

**Menu Configuration**:
- Filières
- Cycles
- Années Scolaires
- Permissions

### 👨‍🏫 Enseignant
**Couleur**: Vert
**Icône**: Person Badge
**Menu Enseignement**:
- Tableau de Bord
- Mes Cours
- Présences
- Notes

**Menu Ressources**:
- Mes Étudiants
- Matériel Pédagogique

### 👨‍🎓 Étudiant
**Couleur**: Bleu
**Icône**: Person
**Menu Navigation**:
- Tableau de Bord
- Mes Cours
- Mes Présences
- Mes Notes

**Menu Informations**:
- Horaires
- Stages
- Annonces

## Utilisation

### Pour les Dashboards
Les vues dashboard utilisent le bon layout automatiquement:

```blade
@extends('layouts.admin')
@section('content')
    <!-- Contenu du dashboard admin -->
@endsection
```

### Pour créer de nouvelles vues
1. Déterminer le rôle ciblé
2. Utiliser le layout approprié

```blade
<!-- Pour une page admin -->
@extends('layouts.admin')

<!-- Pour une page enseignant -->
@extends('layouts.teacher')

<!-- Pour une page étudiant -->
@extends('layouts.student')
```

### Pour ajouter des liens de menu
Modifier le fichier layout approprié et ajouter des éléments `nav-item`:

```blade
<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() === 'ma.route' ? 'active' : '' }}" href="{{ route('ma.route') }}">
        <i class="bi bi-icon"></i> Mon Lien
    </a>
</li>
```

## Styles et Couleurs

### Administrateur
```css
--admin-primary: #1a3a52;
--admin-secondary: #2c5aa0;
--admin-accent: #e74c3c;
```

### Enseignant
```css
--teacher-primary: #2d5016;
--teacher-secondary: #4a7c2c;
--teacher-accent: #27ae60;
```

### Étudiant
```css
--student-primary: #1a3f7f;
--student-secondary: #2563eb;
--student-accent: #3b82f6;
```

## Navigation Automatique

La barre d'en-tête affiche:
- L'icône et le nom du système
- Le rôle de l'utilisateur (Admin, Enseignant, Étudiant)
- Le nom de l'utilisateur dans un dropdown
- Option de déconnexion

## Notes Importantes

1. **Détection du rôle**: Basée sur le `user_type` du profil
2. **Responsive**: Le menu latéral se masque sur mobile (col-md-2)
3. **Sticky navbar**: La barre d'en-tête reste visible en haut lors du scroll
4. **Actifs**: Les liens actifs sont surlignés avec la couleur d'accent

## Évolutions Futures

- [ ] Ajouter des icônes personnalisées par rôle
- [ ] Créer des sous-menus avec les accordéons
- [ ] Ajouter des notifications par rôle
- [ ] Implémenter des thèmes personnalisables
