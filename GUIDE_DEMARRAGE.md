# Guide de Démarrage Rapide - GESTION CREFER

## 🚀 Installation Rapide (5 minutes)

### 1. Installation des dépendances
```bash
cd c:\Users\conce\Desktop\GESTION_ETUDIANT_CREFER
composer install
```

### 2. Configuration de la base de données
Créer la base de données MySQL:
```bash
mysql -u root -p
CREATE DATABASE crefer_db;
EXIT;
```

### 3. Configuration du fichier .env
Le fichier `.env` est déjà configuré avec:
```
APP_NAME=GESTION_CREFER
DB_CONNECTION=mysql
DB_DATABASE=crefer_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Génération de la clé d'application
```bash
php artisan key:generate
```

### 5. Exécution des migrations
```bash
php artisan migrate
```

### 6. Créer un utilisateur administrateur (optionnel)
```bash
php artisan tinker
```

Puis exécuter:
```php
User::create([
    'name' => 'Administrateur',
    'email' => 'admin@crefer.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'is_active' => true
]);
exit()
```

### 7. Démarrer l'application
```bash
php artisan serve
```

L'application sera accessible à: **http://localhost:8000**

---

## 📋 Première Utilisation

### Étape 1: Créer des Étudiants
1. Cliquer sur **"Étudiants"** dans le menu
2. Cliquer sur **"Ajouter un Étudiant"**
3. Remplir les informations:
   - Prénom et Nom
   - Email (unique)
   - Matricule (unique)
   - Date de naissance (optionnel)
   - Adresse (optionnel)
4. Cliquer sur **"Créer"**

### Étape 2: Créer des Cours
1. Cliquer sur **"Cours"** dans le menu
2. Cliquer sur **"Ajouter un Cours"**
3. Remplir les informations:
   - Nom du cours
   - Code du cours (unique)
   - Durée en heures
   - Date de début et fin
   - Description (optionnel)
4. Cliquer sur **"Créer"**

### Étape 3: Inscrire des Étudiants aux Cours
1. Aller à la page d'un cours
2. Voir les étudiants disponibles dans la section "Étudiants Inscrits"
3. Les étudiants actifs s'inscriront automatiquement

### Étape 4: Créer des Séances de Classe
1. Aller à un cours
2. Cliquer sur **"Ajouter une Séance"**
3. Remplir les informations:
   - Date de la séance
   - Heure de début et fin
   - Lieu (optionnel)
   - Notes (optionnel)
4. Cliquer sur **"Créer"**

### Étape 5: Enregistrer la Présence
1. Aller à la page d'une séance
2. Cliquer sur **"Présence"**
3. Pour chaque étudiant, sélectionner:
   - **Présent** : L'étudiant a assisté
   - **Absent** : L'étudiant n'a pas assisté
   - **Retard** : L'étudiant est arrivé en retard
   - **Justifié** : L'étudiant a une justification
4. Cliquer sur **"Enregistrer la Présence"**

### Étape 6: Consulter les Rapports
**Par Étudiant:**
1. Aller à la page d'un étudiant
2. Cliquer sur **"Rapport Présence"**
3. Voir le taux de présence par cours

**Par Cours:**
1. Aller à la page d'un cours
2. Cliquer sur **"Rapport Présence"**
3. Optionnel: Filtrer par date (à partir du, jusqu'au)
4. Voir les statistiques de tous les étudiants

---

## 🎨 Vue d'ensemble de l'Interface

```
┌─────────────────────────────────────────────────────────────┐
│  GESTION CREFER          [Utilisateur ▼]                     │
├───────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌──────────────┐   ┌─────────────────────────────────────┐ │
│  │              │   │  Tableau de Bord                     │ │
│  │  ► Accueil   │   │  • Total Étudiants: X               │ │
│  │  ► Étudiants │   │  • Cours Actifs: Y                  │ │
│  │  ► Cours     │   │  • Séances: Z                       │ │
│  │  ► Paramètres│   │                                     │ │
│  │              │   │  [Étudiants Récents] [Cours Récents]│ │
│  └──────────────┘   └─────────────────────────────────────┘ │
│                                                               │
└───────────────────────────────────────────────────────────────┘
```

---

## 📊 Modèles de Données

### Étudiant
```
ID | Prénom | Nom | Email | Matricule | Status | Inscription
```

### Cours
```
ID | Nom | Code | Durée | Date Début | Date Fin | Status
```

### Séance de Classe
```
ID | Cours | Date | Heure Début | Heure Fin | Lieu | Status
```

### Présence
```
ID | Étudiant | Séance | Status (Présent/Absent/Retard/Justifié) | Remarques
```

---

## 🔐 Gestion des Utilisateurs

### Rôles
- **Admin** : Accès complet
- **User** : Accès limité aux consultations et enregistrement de présence

### Créer un utilisateur via Tinker
```bash
php artisan tinker
User::create(['name' => 'Jean', 'email' => 'jean@crefer.com', 'password' => bcrypt('pass123'), 'role' => 'user']);
exit()
```

---

## 🛠️ Commandes Utiles

```bash
# Vérifier l'état de l'application
php artisan list

# Réinitialiser complètement la base de données
php artisan migrate:reset
php artisan migrate

# Accéder à la console interactive
php artisan tinker

# Vider les cache
php artisan cache:clear
php artisan config:clear

# Afficher les routes disponibles
php artisan route:list
```

---

## ❓ Dépannage Rapide

| Problème | Solution |
|----------|----------|
| Erreur "database connection refused" | Vérifier `.env` et que MySQL est démarré |
| 404 Not Found | Les migrations n'ont pas été exécutées |
| CSRF token mismatch | Vider le cache: `php artisan cache:clear` |
| Erreur de permission | Vérifier les permissions du dossier `storage/` |

---

## 📱 Structure des Menus

### Navigation Principale
- **Tableau de Bord** : Vue d'ensemble
- **Étudiants** : Gestion complète des étudiants
- **Cours** : Gestion complète des cours
- **Paramètres** (Admin) : Configuration

### Actions Rapides
- Ajouter un étudiant
- Ajouter un cours
- Ajouter une séance
- Enregistrer une présence
- Voir un rapport

---

## 📞 Support

Pour toute question:
1. Consulter la documentation complète dans `DOCUMENTATION.md`
2. Vérifier les logs dans `storage/logs/laravel.log`
3. Contacter l'équipe support de CREFER

---

**Bienvenue sur GESTION CREFER!** 🎓

Version 1.0.0 | Décembre 2025
