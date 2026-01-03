# Navigation Hiérarchique des Présences

## 📋 Vue d'ensemble

Le système de gestion des présences a été restructuré pour suivre une navigation hiérarchique logique :

```
Année Scolaire
    ↓
Filière / Classe
    ↓
Cours
    ↓
Étudiants de la Filière
    ↓
Enregistrement des Présences
```

Cette structure permet une gestion ordonnée et efficace des absences.

---

## 🔄 Processus Étape par Étape

### Étape 1: Sélection de l'Année Scolaire
**Route**: `GET /attendance/select-year`

- Affiche toutes les années scolaires disponibles
- L'utilisateur sélectionne l'année pour laquelle enregistrer les présences
- Les années sont triées par ordre décroissant

**Interface**:
- Cartes visuelles pour chaque année
- Affichage des dates de début et fin
- Transition smooth au survol

---

### Étape 2: Sélection de la Filière/Classe
**Route**: `POST /attendance/select-filiere`

- Filtre les classes disponibles pour l'année scolaire sélectionnée
- Affiche:
  - Nom de la classe/filière
  - Cycle associé
  - Nombre d'étudiants
- Navigation facile avec bouton retour

**Données affichées**:
```
Classes avec des étudiants inscrits pour l'année sélectionnée
```

---

### Étape 3: Affichage des Cours
**Route**: `POST /attendance/view-courses`

- Liste tous les cours de la filière sélectionnée
- Pour chaque cours:
  - Nom du cours
  - Code du cours
  - Nombre de sessions
  - Bouton d'accès aux présences

**Interface**:
- Tableau avec cours
- Sidebar affichant la liste des étudiants
- Compteur d'étudiants

---

### Étape 4: Enregistrement des Présences
**Route**: `GET /attendance/view-course/{courseId}`

- Affiche tous les étudiants de la filière
- Pour chaque étudiant:
  - Nom complet
  - Email
  - Numéro de téléphone
  - Case à cocher Présent/Absent

**Fonctionnalités**:
- Sélection de la date de la session
- Boutons de raccourci:
  - "Tous Présents" (coche tous)
  - "Tous Absents" (décoche tous)
- Affichage des statistiques en temps réel
  - Nombre de présents
  - Nombre d'absents
  - Taux de présence (%)

---

### Étape 5: Enregistrement des Données
**Route**: `POST /attendance/record/{courseId}`

- Valide les données du formulaire
- Enregistre/met à jour les présences pour chaque étudiant
- Crée ou met à jour les enregistrements d'absence
- Affiche un message de succès

---

## 🔐 Autorisation et Sécurité

Toutes les routes requièrent:
- Authentification: `middleware('auth')`
- Autorisation: `can('create', Attendance::class)` (Admin ou Enseignant)

Les routes vérifient:
- L'existence de l'année scolaire
- L'existence de la classe
- L'existence du cours
- Que l'utilisateur a permission d'accéder aux présences

---

## 📊 Structure des Données

### Modèles utilisés:

```php
AcademicYear
├── Cycle
├── Classroom
│   ├── Course
│   │   ├── ClassSession
│   │   └── Attendance
│   └── Profile (Students)
└── ProfileAcademicYear
```

### Colonnes Attendance:
- `profile_id` - ID de l'étudiant
- `course_id` - ID du cours
- `is_student` - Boolean (Présent = true, Absent = false)
- `created_at` - Date d'enregistrement

---

## 🎯 Cas d'Utilisation

### Workflow Administrateur:
1. Admin clique "Gestion Présences" du dashboard
2. Sélectionne l'année (ex: 2024-2025)
3. Sélectionne la classe (ex: Classe L3 Informatique)
4. Sélectionne le cours (ex: Développement Web)
5. Enregistre les présences des 30 étudiants
6. Valide et reçoit confirmation

### Workflow Enseignant:
1. Enseignant accède via "Gestion Présences"
2. Effectue les mêmes étapes que l'admin
3. N'a accès qu'aux classes/cours qu'il enseigne (si implémenté)

---

## 🚀 Activation du Système

### 1. Vérifier les autorisations
Assurez-vous que les rôles ont les permissions:

```php
// app/Models/User.php
// Admin et Teacher doivent avoir 'create_attendance'
```

### 2. Créer les données de base:
- Années scolaires (AcademicYear)
- Cycles (Cycle)
- Classes (Classroom)
- Cours (Course)
- Classes Sessions (ClassSession)
- Étudiants (Profile avec user_type = 'student')

### 3. Accéder au système:
- Via dashboard admin: Bouton "Gestion Présences"
- URL directe: `/attendance/select-year`

---

## 🛠️ Fichiers Créés/Modifiés

### Créés:
- `app/Http/Controllers/AttendanceManagementController.php` - Contrôleur principal
- `resources/views/attendance/select-year.blade.php` - Sélection année
- `resources/views/attendance/select-filiere.blade.php` - Sélection classe
- `resources/views/attendance/view-courses.blade.php` - Affichage cours
- `resources/views/attendance/view-course.blade.php` - Présences

### Modifiés:
- `routes/web.php` - 5 nouvelles routes
- `resources/views/dashboard/admin.blade.php` - Bouton accès

---

## 💡 Fonctionnalités Additionnelles Possibles

### À court terme:
- [ ] Rapport de présence par étudiant
- [ ] Export Excel des présences
- [ ] Historique des modifications
- [ ] Notification par email aux absents

### À long terme:
- [ ] Application mobile pour marquer les présences
- [ ] QR code pour accès rapide
- [ ] Synchronisation avec système de paie
- [ ] Graphiques de présence par étudiant

---

## 🐛 Dépannage

**Problème**: Aucune année scolaire visible
- **Solution**: Créer une année scolaire via Paramètres → Années Scolaires

**Problème**: Aucune classe visible pour une année
- **Solution**: Assigner des étudiants à une classe pour cette année

**Problème**: Aucun cours visible
- **Solution**: Créer un cours et une classe session pour cette classe

**Problème**: Erreur d'autorisation
- **Solution**: Vérifier que l'utilisateur a le rôle 'admin' ou 'teacher'

---

## 📧 Support

Pour toute question ou problème avec le système de présences, contactez l'administrateur système.

**Dernière mise à jour**: 3 janvier 2026
