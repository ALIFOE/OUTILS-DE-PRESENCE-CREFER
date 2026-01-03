# 📋 Checklist de Validation des Vues Créées

## ✅ Vérification de la Structure

Utilisez cette checklist pour valider que toutes les vues ont été correctement créées et sont accessibles.

---

## 🗂️ Vérification par Dossier

### 1. Cycles
- [ ] `/resources/views/cycles/index.blade.php` existe
- [ ] `/resources/views/cycles/create.blade.php` existe
- [ ] `/resources/views/cycles/edit.blade.php` existe
- [ ] `/resources/views/cycles/show.blade.php` existe
- [ ] Index contient un tableau avec les colonnes: name, start_date, end_date, description
- [ ] Create a un formulaire avec validations
- [ ] Edit peut modifier tous les champs
- [ ] Show affiche les détails

### 2. Classrooms
- [ ] `/resources/views/classrooms/index.blade.php` existe
- [ ] `/resources/views/classrooms/create.blade.php` existe
- [ ] `/resources/views/classrooms/edit.blade.php` existe
- [ ] `/resources/views/classrooms/show.blade.php` existe
- [ ] Form contient: name, description
- [ ] Soft delete supporté

### 3. Hours
- [ ] `/resources/views/hours/index.blade.php` existe
- [ ] `/resources/views/hours/create.blade.php` existe
- [ ] `/resources/views/hours/edit.blade.php` existe
- [ ] `/resources/views/hours/show.blade.php` existe
- [ ] Field time_slot en format texte (HH:MM - HH:MM)

### 4. Academic Years
- [ ] `/resources/views/academic-years/index.blade.php` existe
- [ ] `/resources/views/academic-years/create.blade.php` existe
- [ ] `/resources/views/academic-years/edit.blade.php` existe
- [ ] `/resources/views/academic-years/show.blade.php` existe
- [ ] Status displayed comme badge (pending/active/closed)
- [ ] Date range validation (start < end)

### 5. Profiles
- [ ] `/resources/views/profiles/index.blade.php` existe
- [ ] `/resources/views/profiles/create.blade.php` existe
- [ ] `/resources/views/profiles/edit.blade.php` existe
- [ ] `/resources/views/profiles/show.blade.php` existe
- [ ] Create form a 10+ champs organisés en grille
- [ ] Dropdowns pour cycle_id et classroom_id
- [ ] Gender selector
- [ ] User type selector (student/teacher/admin)

### 6. Courses
- [ ] `/resources/views/courses/index.blade.php` existe
- [ ] `/resources/views/courses/create.blade.php` existe
- [ ] `/resources/views/courses/edit.blade.php` existe
- [ ] `/resources/views/courses/show.blade.php` existe
- [ ] Tableau avec: name, code, duration_hours, dates, status

### 7. Practices
- [ ] `/resources/views/practices/index.blade.php` existe
- [ ] `/resources/views/practices/create.blade.php` existe
- [ ] `/resources/views/practices/edit.blade.php` existe
- [ ] `/resources/views/practices/show.blade.php` existe
- [ ] Champs: name, date, start_date, end_date, description, notes
- [ ] practiceStatus dropdown
- [ ] practiceLocation field

### 8. Internships
- [ ] `/resources/views/internships/index.blade.php` existe
- [ ] `/resources/views/internships/create.blade.php` existe
- [ ] `/resources/views/internships/edit.blade.php` existe
- [ ] `/resources/views/internships/show.blade.php` existe
- [ ] Champs: title, company, startDate, endDate, duration, report

### 9. Permissions
- [ ] `/resources/views/permissions/index.blade.php` existe
- [ ] `/resources/views/permissions/create.blade.php` existe
- [ ] `/resources/views/permissions/edit.blade.php` existe
- [ ] `/resources/views/permissions/show.blade.php` existe
- [ ] is_active affiché comme badge dans index
- [ ] Checkbox pour is_active dans forms

### 10. Products
- [ ] `/resources/views/products/index.blade.php` existe
- [ ] `/resources/views/products/create.blade.php` existe
- [ ] `/resources/views/products/edit.blade.php` existe
- [ ] `/resources/views/products/show.blade.php` existe
- [ ] Badge is_active dans index
- [ ] Thumbnail upload/affichage dans show

### 11. Settings
- [ ] `/resources/views/settings/index.blade.php` existe
- [ ] `/resources/views/settings/create.blade.php` existe
- [ ] `/resources/views/settings/edit.blade.php` existe
- [ ] ⚠️ Pas de show.blade.php (singleton)
- [ ] Array fields: landing_title[], vision_texts[]

### 12. Profile Academic Years
- [ ] `/resources/views/profile-academic-years/index.blade.php` existe
- [ ] `/resources/views/profile-academic-years/create.blade.php` existe
- [ ] `/resources/views/profile-academic-years/edit.blade.php` existe
- [ ] `/resources/views/profile-academic-years/show.blade.php` existe
- [ ] Dropdowns pour: student_id, academic_year_id, cycle_id, class_id
- [ ] enrollmentStatus dropdown

### 13. Attendances
- [ ] `/resources/views/attendances/index.blade.php` existe
- [ ] `/resources/views/attendances/create.blade.php` existe
- [ ] `/resources/views/attendances/edit.blade.php` existe
- [ ] `/resources/views/attendances/show.blade.php` existe
- [ ] Status badges (present=vert, absent=rouge, late=jaune)
- [ ] Dropdowns pour: target_id, course_id, practice_id, hour_id

### 14. Student Events
- [ ] `/resources/views/student-events/index.blade.php` existe
- [ ] `/resources/views/student-events/create.blade.php` existe
- [ ] `/resources/views/student-events/edit.blade.php` existe
- [ ] `/resources/views/student-events/show.blade.php` existe
- [ ] Type dropdown (academic/sports/cultural/social/other)
- [ ] Status dropdown

### 15. Class Sessions
- [ ] `/resources/views/class-sessions/index.blade.php` existe
- [ ] `/resources/views/class-sessions/create.blade.php` existe
- [ ] `/resources/views/class-sessions/edit.blade.php` existe
- [ ] `/resources/views/class-sessions/show.blade.php` existe
- [ ] Dropdowns pour course_id, hour_id, classroom_id

---

## 🎨 Vérifications de Design

### Tailwind CSS
- [ ] Tous les éléments utilisent Tailwind (px-*, py-*, bg-*, text-*)
- [ ] Pas de classes Bootstrap mélangées (sauf courses, class-sessions, attendances qui utilisent bootstrap existant)
- [ ] Couleurs cohérentes: bleu pour créer, jaune pour éditer, rouge pour supprimer

### Responsive Design
- [ ] Tableaux scrollables horizontalement sur mobile
- [ ] Formulaires utilisant grid/flex pour s'adapter
- [ ] Boutons accessibles et cliquables sur mobile

### Accessibilité
- [ ] Labels correctement liés aux inputs (for="field_id")
- [ ] ARIA labels si nécessaire
- [ ] Contraste suffisant des couleurs

---

## 🔗 Vérifications des Formulaires

### Create Forms
- [ ] @csrf token présent
- [ ] All required fields marqués
- [ ] Champs optionnels clairs
- [ ] Textarea pour contenus longs (description, notes)
- [ ] Select avec forelse pour charger les options
- [ ] Validations d'erreur affichées

### Edit Forms
- [ ] @method('PUT') présent
- [ ] old() utilisé pour tous les champs
- [ ] old('field', $model->field) pattern pour FK
- [ ] Valeur pré-sélectionnée dans selects

### Both Forms
- [ ] Boutons Créer/Mettre à Jour et Annuler
- [ ] URL correct dans action (route(...))
- [ ] POST vs PUT correctement utilisés

---

## 📊 Vérifications des Index Views

- [ ] Titre avec "Gestion des [Entities]"
- [ ] Bouton "+ Nouveau" en haut à droite
- [ ] Message de succès affiché si Session::get('success')
- [ ] État vide avec lien de création
- [ ] Tableau avec hover effects
- [ ] Colonnes: données principales + Actions
- [ ] Actions: Voir, Éditer, Supprimer
- [ ] Delete avec confirmation Javascript
- [ ] Links utilisant route() helper

---

## 📄 Vérifications des Show Views

- [ ] Titre avec nom de l'entité
- [ ] Boutons Éditer et Retour en haut
- [ ] Grille 2 colonnes pour affichage
- [ ] Badges de statut colorés
- [ ] Dates formatées (d/m/Y H:i)
- [ ] Fallback "Non défini/e" pour optionnels
- [ ] Bouton Supprimer avec confirmation
- [ ] Timestamps (created_at)

---

## 🚀 Test Fonctionnel

### Dans le Navigateur
```
1. Aller à http://localhost/cycles
2. Vérifier que la page se charge
3. Cliquer "+ Nouveau Cycle"
4. Remplir le formulaire
5. Cliquer "Créer"
6. Vérifier que "Créé avec succès" s'affiche
7. Cliquer "Voir" sur la ligne créée
8. Vérifier les détails affichés
9. Cliquer "Éditer"
10. Modifier un champ
11. Cliquer "Mettre à Jour"
12. Vérifier la modification
13. Cliquer "Supprimer"
14. Confirmer la suppression
15. Revenir à la liste
```

Répéter pour chaque entité.

---

## 🔐 Vérifications de Sécurité

- [ ] CSRF tokens dans tous les formulaires POST
- [ ] Method spoofing pour PUT/DELETE (@method)
- [ ] Soft delete confirmé en JS (return confirm())
- [ ] Validation côté serveur (Laravel Request validation)
- [ ] Autorisation vérifiée dans contrôleurs (auth middleware)

---

## 📝 Commandes de Vérification

```bash
# Lister tous les fichiers Blade
find resources/views -name "*.blade.php" | wc -l

# Vérifier les routes
php artisan route:list | grep cycles

# Tester une page (curl)
curl http://localhost/cycles 2>/dev/null | grep "Gestion des"

# Valider la syntaxe Blade
php artisan tinker
>>> view('cycles.index')

# Voir les erreurs
tail -f storage/logs/laravel.log
```

---

## 📌 Résumé Final

| Vérification | Statut | Notes |
|-------------|--------|-------|
| Tous les dossiers créés | ✅ | 15 dossiers |
| Tous les fichiers créés | ✅ | ~60 fichiers |
| Structure cohérente | ✅ | Index, Create, Edit, Show |
| Design Tailwind | ✅ | Sauf courses, class-sessions |
| CSRF & sécurité | ✅ | Tous les formulaires |
| Validations affichées | ✅ | @error sur champs |
| Relations FK | ✅ | Dropdowns peuplés |
| Routes définies | ⏳ | À ajouter dans web.php |
| Contrôleurs créés | ⏳ | À créer (15 fichiers) |

---

## ❓ Dépannage

### Erreur: "View not found"
- Vérifier le chemin du fichier
- S'assurer que `@extends('layouts.app')` est correct
- Vérifier que layouts/app.blade.php existe

### Erreur: "Route not found"
- Ajouter les routes dans `routes/web.php`
- Exécuter `php artisan route:cache --clear`
- Vérifier les noms des routes

### Erreur: "Undefined variable"
- Vérifier que le contrôleur passe la variable en compact()
- Utiliser `compact('variable1', 'variable2')`

### Erreur: "Column not found"
- Vérifier le nom exact du champ dans la base de données
- Exécuter les migrations: `php artisan migrate`
- Vérifier la structure avec `php artisan tinker`

---

## 📚 Ressources

- [Laravel Routing](https://laravel.com/docs/routing)
- [Blade Templating](https://laravel.com/docs/blade)
- [Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)
- [Form Validation](https://laravel.com/docs/validation)
- [Tailwind CSS](https://tailwindcss.com)
