# Gestion des Étudiants CREFER

## Vue d'ensemble

Ce projet Laravel est une application web complète de gestion des étudiants et de leur présence pour l'École de Formation Professionnelle CREFER. Il permet de gérer les étudiants, les cours, les séances de classe et le suivi de la présence.

## Fonctionnalités

### 1. Gestion des Étudiants
- Création et modification des profils d'étudiants
- Enregistrement des informations personnelles et de contact
- Gestion du statut des étudiants (actif, inactif, diplômé, suspendu)
- Affichage détaillé des informations et des cours inscrits

### 2. Gestion des Cours
- Création et édition des cours
- Gestion du statut des cours (planifié, en cours, terminé, annulé)
- Inscription des étudiants aux cours
- Visualisation des étudiants inscrits par cours

### 3. Gestion des Séances de Classe
- Création des séances de cours (date, heure, lieu)
- Modification et suppression des séances
- Gestion du statut des séances (planifiée, terminée, annulée)

### 4. Suivi de la Présence
- Enregistrement de la présence (présent, absent, retard, justifié)
- Enregistrement en masse de la présence pour une séance
- Rapports de présence par étudiant
- Rapports de présence par cours avec filtrage par date
- Calcul automatique du taux de présence

### 5. Tableau de Bord
- Vue d'ensemble des statistiques (total étudiants, cours actifs, séances)
- Affichage des étudiants et cours récents

## Architecture

### Structure de la Base de Données

```
- users (administrateurs et utilisateurs)
  - id, name, email, password, role, is_active, created_at, updated_at

- students (étudiants)
  - id, first_name, last_name, email, phone, registration_number
  - date_of_birth, address, city, postal_code, status, enrollment_date
  - created_at, updated_at

- courses (cours)
  - id, name, description, code, duration_hours
  - start_date, end_date, status, created_at, updated_at

- class_sessions (séances de classe)
  - id, course_id, session_date, start_time, end_time
  - location, notes, status, created_at, updated_at

- attendances (présences)
  - id, student_id, class_session_id, status, remarks, created_at, updated_at

- course_student (inscriptions aux cours)
  - id, course_id, student_id, enrollment_status
  - enrollment_date, completion_date, created_at, updated_at
```

### Modèles Eloquent

- `User` : Représente un utilisateur du système
- `Student` : Représente un étudiant
- `Course` : Représente un cours
- `ClassSession` : Représente une séance de classe
- `Attendance` : Représente un enregistrement de présence

### Contrôleurs

- `DashboardController` : Gère le tableau de bord
- `StudentController` : CRUD des étudiants
- `CourseController` : CRUD des cours et inscription
- `ClassSessionController` : Gestion des séances de classe
- `AttendanceController` : Enregistrement et rapports de présence

## Installation et Configuration

### Prérequis
- PHP >= 8.0
- Composer
- MySQL ou MariaDB
- Node.js (optionnel, pour les assets frontend)

### Étapes d'installation

1. **Cloner le projet**
```bash
cd c:\Users\conce\Desktop\GESTION_ETUDIANT_CREFER
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données dans `.env`**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crefer_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Créer la base de données**
```bash
mysql -u root -p
CREATE DATABASE crefer_db;
EXIT;
```

6. **Exécuter les migrations**
```bash
php artisan migrate
```

7. **Créer un utilisateur admin (optionnel)**
```bash
php artisan tinker
# Dans la console Tinker:
User::create(['name' => 'Admin', 'email' => 'admin@crefer.com', 'password' => bcrypt('password'), 'role' => 'admin', 'is_active' => true]);
exit()
```

8. **Démarrer le serveur**
```bash
php artisan serve
```

L'application sera accessible à `http://localhost:8000`

## Rôles et Permissions

### Administrateur (admin)
- Accès complet à toutes les fonctionnalités
- Gestion des utilisateurs
- Gestion des paramètres du système

### Utilisateur (user)
- Consultation des étudiants et cours
- Enregistrement de la présence
- Accès aux rapports

## Routes Principales

```
GET    /dashboard                           - Tableau de bord
GET    /students                            - Liste des étudiants
POST   /students                            - Créer un étudiant
GET    /students/{id}                       - Détails d'un étudiant
PUT    /students/{id}                       - Modifier un étudiant
DELETE /students/{id}                       - Supprimer un étudiant

GET    /courses                             - Liste des cours
POST   /courses                             - Créer un cours
GET    /courses/{id}                        - Détails d'un cours
PUT    /courses/{id}                        - Modifier un cours
DELETE /courses/{id}                        - Supprimer un cours

GET    /courses/{id}/sessions/{session}     - Séances du cours
POST   /courses/{id}/sessions               - Créer une séance

GET    /sessions/{id}/attendance            - Gestion présence
POST   /sessions/{id}/attendance            - Enregistrer présence
POST   /sessions/{id}/attendance/bulk       - Enregistrement en masse

GET    /students/{id}/attendance-report     - Rapport présence étudiant
GET    /courses/{id}/attendance-report      - Rapport présence cours
```

## Utilisation

### Créer un Étudiant
1. Naviguer vers "Étudiants" dans le menu
2. Cliquer sur "Ajouter un Étudiant"
3. Remplir le formulaire avec les informations de l'étudiant
4. Cliquer sur "Créer"

### Créer un Cours
1. Naviguer vers "Cours" dans le menu
2. Cliquer sur "Ajouter un Cours"
3. Remplir les informations du cours
4. Cliquer sur "Créer"

### Inscrire un Étudiant à un Cours
1. Aller aux détails d'un cours
2. Le système affiche automatiquement les étudiants actifs
3. Cliquer sur "Voir" pour consulter les détails

### Créer une Séance de Classe
1. Aller aux détails d'un cours
2. Cliquer sur "Ajouter une Séance"
3. Remplir date, heure et lieu
4. Cliquer sur "Créer"

### Enregistrer la Présence
1. Aller à la séance de classe
2. Cliquer sur "Présence"
3. Sélectionner le statut de présence pour chaque étudiant
4. Cliquer sur "Enregistrer la Présence"

### Consulter les Rapports de Présence
- **Par étudiant** : Aller au détail d'un étudiant → "Rapport Présence"
- **Par cours** : Aller au détail d'un cours → "Rapport Présence"

## Technologies Utilisées

- **Framework** : Laravel 9.x
- **Base de données** : MySQL
- **Frontend** : Bootstrap 5
- **Authentification** : Laravel Auth
- **ORM** : Eloquent

## Fichiers Clés

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── StudentController.php
│   │   ├── CourseController.php
│   │   ├── ClassSessionController.php
│   │   └── AttendanceController.php
├── Models/
│   ├── User.php
│   ├── Student.php
│   ├── Course.php
│   ├── ClassSession.php
│   └── Attendance.php

database/
├── migrations/
│   ├── 2025_12_15_000001_create_users_table.php
│   ├── 2025_12_15_000002_create_students_table.php
│   ├── 2025_12_15_000003_create_courses_table.php
│   ├── 2025_12_15_000004_create_class_sessions_table.php
│   ├── 2025_12_15_000005_create_attendances_table.php
│   └── 2025_12_15_000006_create_course_student_table.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard/
    │   └── index.blade.php
    ├── students/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── show.blade.php
    │   └── edit.blade.php
    ├── courses/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── show.blade.php
    │   └── edit.blade.php
    ├── class-sessions/
    │   ├── create.blade.php
    │   └── edit.blade.php
    └── attendances/
        ├── index.blade.php
        ├── student-report.blade.php
        └── course-report.blade.php

routes/
└── web.php
```

## Améliorations Futures

- [ ] Export des rapports en PDF
- [ ] Système de notifications par email
- [ ] Interface API REST
- [ ] Application mobile
- [ ] Graphiques et statistiques avancées
- [ ] Gestion des retards et justifications
- [ ] Système de permissions granulaires
- [ ] Intégration SMS pour alertes
- [ ] Backup automatique de la base de données

## Dépannage

### La page de connexion apparaît
- Assurez-vous que vous êtes connecté
- Vérifiez les fichiers d'authentification dans `routes/auth.php`

### Erreur "Database connection refused"
- Vérifiez les paramètres de configuration dans `.env`
- Assurez-vous que le service MySQL est démarré

### Migrations échouent
```bash
php artisan migrate:reset
php artisan migrate
```

## Support et Contact

Pour toute question ou problème, veuillez contacter l'équipe de support de CREFER.

## Licence

Ce projet est propriétaire de CREFER.

---

**Version** : 1.0.0  
**Dernière mise à jour** : 15 décembre 2025
