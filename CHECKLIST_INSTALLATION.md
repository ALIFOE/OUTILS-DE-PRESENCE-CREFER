# ✅ CHECKLIST INSTALLATION & DÉPLOIEMENT

## Phase 1: Préparation (5 minutes)

### Vérifier les Prérequis
- [ ] PHP 8.0+ installé (`php --version`)
- [ ] MySQL 5.7+ installé et démarré
- [ ] Composer installé (`composer --version`)
- [ ] Git installé (optionnel) (`git --version`)

### Vérifier l'Accès aux Outils
```powershell
# Tester que tout est accessible:
php -v
composer -v
mysql -u root (puis 'exit')
```

---

## Phase 2: Téléchargement et Configuration (2 minutes)

### Dossier du Projet
- [ ] Dossier `GESTION_ETUDIANT_CREFER` existe
- [ ] Naviger dans le dossier:
```powershell
cd c:\Users\conce\Desktop\GESTION_ETUDIANT_CREFER
```

### Vérifier les Fichiers Critiques
```powershell
# Doit afficher la liste des fichiers
dir /B
```

Doit voir:
- [ ] `composer.json`
- [ ] `.env`
- [ ] `artisan`
- [ ] `app/`, `database/`, `routes/` folders

---

## Phase 3: Installation des Dépendances (3-5 minutes)

### Installer Composer
```powershell
composer install
```

Doit terminer avec:
- [ ] "Successfully installed X packages and Y autoloaders"
- [ ] Pas d'erreurs
- [ ] Dossier `vendor/` créé

**Si échoue**: 
```powershell
# Nettoyer et réessayer
composer install --no-interaction --prefer-dist --optimize-autoloader
```

---

## Phase 4: Configuration de l'Application (2 minutes)

### Générer la Clé d'Application
```powershell
php artisan key:generate
```

Doit afficher:
- [ ] ✅ "Application key set successfully."

**Vérifier .env**:
```powershell
# Vérifier que APP_KEY est défini
(Get-Content .env | Select-String APP_KEY).ToString()
```

---

## Phase 5: Configuration Base de Données (3 minutes)

### Créer la Base de Données MySQL

**Option A: Via MySQL CLI**
```powershell
mysql -u root -e "CREATE DATABASE crefer_db;"
```

**Option B: Via MySQL Workbench**
1. Ouvrir MySQL Workbench
2. New Connection → root
3. Execute: `CREATE DATABASE crefer_db;`

**Option C: Via PhpMyAdmin**
1. Ouvrir http://localhost/phpmyadmin
2. Créer BD "crefer_db"

### Vérifier le .env
```powershell
# Vérifier que la configuration est correcte:
Get-Content .env | Select-String "^DB_"
```

Doit voir:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=crefer_db
DB_USERNAME=root
DB_PASSWORD=
```

✅ **Important**: Si DB_PASSWORD n'est pas vide, adapter avec votre mot de passe

---

## Phase 6: Migrations de Base de Données (2 minutes)

### Exécuter les Migrations
```powershell
php artisan migrate
```

Doit afficher:
- [ ] "Migrated: ...create_users_table"
- [ ] "Migrated: ...create_students_table"
- [ ] "Migrated: ...create_courses_table"
- [ ] "Migrated: ...create_class_sessions_table"
- [ ] "Migrated: ...create_attendances_table"
- [ ] "Migrated: ...create_course_student_table"
- [ ] 6 migrations totales

### Vérifier les Tables dans MySQL
```sql
USE crefer_db;
SHOW TABLES;
```

Doit afficher:
- [ ] attendances
- [ ] class_sessions
- [ ] course_student
- [ ] courses
- [ ] failed_jobs
- [ ] migrations
- [ ] password_resets
- [ ] sessions
- [ ] students
- [ ] users

---

## Phase 7: Données de Test (1 minute)

### Charger les Seeders (Optionnel)
```powershell
php artisan db:seed
```

Doit afficher:
- [ ] Aucune erreur
- [ ] Seeders complétés

### Vérifier les Données
```sql
SELECT COUNT(*) FROM students;  -- Doit afficher 5
SELECT COUNT(*) FROM courses;   -- Doit afficher 4
SELECT COUNT(*) FROM users;     -- Doit afficher 2
```

---

## Phase 8: Lancement du Serveur (1 minute)

### Démarrer le Serveur Laravel
```powershell
php artisan serve
```

Doit afficher:
```
   INFO  Server running on [http://127.0.0.1:8000].

  Press Ctrl+C to quit
```

- [ ] Pas d'erreur
- [ ] Port 8000 ouvert

---

## Phase 9: Test de l'Application (5 minutes)

### Accéder à l'Application
```
Ouvrir un navigateur → http://localhost:8000
```

**Checklist de vérification**:

### Page de Connexion
- [ ] Page charge correctement
- [ ] Design Bootstrap visible
- [ ] Champs email/password visibles
- [ ] Bouton "Login" présent

### Connexion Admin
```
Email:    admin@crefer.com
Password: password
```

- [ ] Connexion réussie
- [ ] Redirection vers tableau de bord
- [ ] Pas d'erreur

### Tableau de Bord
- [ ] Titre "Dashboard" visible
- [ ] Statistiques affichées:
  - [ ] "Total Students: 5"
  - [ ] "Total Courses: 4"
  - [ ] "Total Sessions: X"
- [ ] Menu de navigation visible (sidebar)
- [ ] Bouton déconnexion visible

### Navigation
- [ ] Cliquer "Students" → Voir liste de 5 étudiants
- [ ] Cliquer "Courses" → Voir liste de 4 cours
- [ ] Cliquer sur un cours → Voir les séances

### Test CRUD Étudiant
1. Cliquer "Students" → "Add Student"
   - [ ] Formulaire charge
2. Remplir données test:
   ```
   First Name: Test
   Last Name: User
   Email: test@example.com
   Registration Number: TEST001
   ```
   - [ ] Bouton "Create" cliquable
3. Cliquer "Create"
   - [ ] Message "Successfully created"
   - [ ] Nouvel étudiant dans la liste
4. Cliquer sur l'étudiant
   - [ ] Détails s'affichent
5. Cliquer "Edit"
   - [ ] Formulaire d'édition
   - [ ] Données pré-remplies
6. Cliquer "Update"
   - [ ] Mise à jour réussie
7. Cliquer "Delete"
   - [ ] Confirmation demandée
   - [ ] Étudiant supprimé

### Test Rapport Présence
1. Cliquer "Courses" → Ouvrir un cours
2. Cliquer "Attendance"
   - [ ] Formulaire présence s'affiche
   - [ ] Étudiants inscrits listés
3. Sélectionner un statut (Present/Absent/Late/Excused)
   - [ ] Options disponibles
4. Cliquer "Record"
   - [ ] "Successfully recorded"
5. Cliquer "Report"
   - [ ] Statistiques affichées
   - [ ] Pourcentages calculés

### Test Responsive
- [ ] Réduire la fenêtre (F12 → Responsive Design Mode)
- [ ] Navigation s'adapte au mobile
- [ ] Tableaux scrollables
- [ ] Boutons accessibles sur petit écran

### Déconnexion
1. Cliquer profil (coin haut droit)
2. Cliquer "Logout"
   - [ ] Redirection vers login
   - [ ] Session terminée

---

## Phase 10: Validation Finale

### Tests Critiques
- [ ] ✅ Application démarre sans erreur
- [ ] ✅ Connexion fonctionne
- [ ] ✅ Tableau de bord affiche
- [ ] ✅ CRUD Étudiant fonctionne
- [ ] ✅ CRUD Cours fonctionne
- [ ] ✅ Enregistrement présence fonctionne
- [ ] ✅ Rapports affichent données
- [ ] ✅ Design responsive
- [ ] ✅ Pas d'erreurs JavaScript
- [ ] ✅ Base de données persiste données

### Vérification Logs
```powershell
# Afficher les logs
Get-Content storage\logs\laravel.log | Select-Object -Last 20
```

- [ ] Pas d'erreurs critiques
- [ ] Warnings seulement si non-bloquants

### Performance
- [ ] Pages chargent < 2 secondes
- [ ] Pas de lag visible
- [ ] Pas de timeout

---

## Phase 11: Configuration Production (À Faire Avant Déploiement)

### Sécurité
- [ ] `APP_DEBUG=false` dans .env
- [ ] `APP_ENV=production` dans .env
- [ ] Changer le mot de passe admin
- [ ] Changer le mot de passe user
- [ ] Générer une nouvelle clé APP_KEY
- [ ] Configurer HTTPS

### Optimisation
```powershell
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

- [ ] Cache configuré
- [ ] Routes cachées
- [ ] Vues compilées

### Sauvegarde
- [ ] Backup de la BD créé
- [ ] Dossier storage en backup
- [ ] Scripts de restauration testés

### Monitoring
- [ ] Logs configurés
- [ ] Monitoring activé
- [ ] Alertes en place

---

## Phase 12: Post-Installation

### Documentation
- [ ] Lire README.md
- [ ] Lire GUIDE_DEMARRAGE.md pour utilisateurs
- [ ] Lire DOCUMENTATION.md pour développeurs
- [ ] Lire PROCHAINES_ETAPES.md pour roadmap

### Formation Utilisateurs
- [ ] Admin formé sur tous les modules
- [ ] Users formés sur enregistrement présence
- [ ] Rapports expliqués
- [ ] Processus de backup connus

### Maintenance
- [ ] Schedule backup automatique
- [ ] Monitoring logs
- [ ] Plan de mise à jour
- [ ] Contact support défini

---

## 🚨 Troubleshooting Rapide

| Erreur | Solution |
|--------|----------|
| "Composer not found" | Installer Composer |
| "Connection refused" | Démarrer MySQL |
| "SQLSTATE[HY000]" | `CREATE DATABASE crefer_db;` |
| "Class not found" | `composer install` |
| "Port 8000 in use" | `php artisan serve --port=3001` |
| "Migrations pending" | `php artisan migrate` |
| "403 Forbidden" | Vérifier permissions fichiers |
| "Session expired" | Vider `storage/sessions/` |

---

## ✅ Résumé Installation (Copier-Coller Complet)

```powershell
# Copier la ligne entière et exécuter dans PowerShell:
cd c:\Users\conce\Desktop\GESTION_ETUDIANT_CREFER; composer install; php artisan key:generate; php artisan migrate; php artisan db:seed; php artisan serve
```

Puis ouvrir: `http://localhost:8000`

---

## 📋 Après Installation

✅ **Immédiatement**:
1. Se connecter avec admin@crefer.com
2. Vérifier tableau de bord
3. Créer un étudiant test
4. Enregistrer une présence

✅ **Dans 1-2 heures**:
1. Lire GUIDE_DEMARRAGE.md
2. Explorer tous les modules
3. Tester tous les CRUD
4. Vérifier les rapports

✅ **Dans le jour**:
1. Former les utilisateurs
2. Charger données réelles
3. Configurer sauvegardes
4. Mettre en place monitoring

---

## 📞 Support

- **Docs**: Consulter les fichiers .md fournis
- **Logs**: `storage/logs/laravel.log`
- **Debug**: Mettre `APP_DEBUG=true` dans .env (dév uniquement)
- **Forum**: Stack Overflow tag `laravel`

---

## 🎉 Succès!

Si vous avez ✅ tout ce qui précède, **GESTION CREFER est prêt!**

**Prochaines étapes** → Consultez `PROCHAINES_ETAPES.md`

---

**Statut d'Installation**: ⏳ En Attente de Démarrage
**Date de Completion**: [À remplir]
**Installé Par**: [À remplir]
**Notes**: [À remplir]
