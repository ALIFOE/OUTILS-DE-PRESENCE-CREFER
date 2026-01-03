# 🎯 Guide de Démarrage - API REST Backend

**Dernière mise à jour**: 31 décembre 2025  
**Version du Projet**: 2.0 (Refactorisé)

---

## 📦 Prérequis

- **PHP** >= 8.2
- **Laravel** >= 11.0
- **PostgreSQL** ou **MySQL** >= 5.7
- **Composer**
- **Node.js** (pour le frontend)

---

## 🚀 Installation Rapide

### 1. Configuration Initiale

```bash
# Cloner le dépôt
cd GESTION_ETUDIANT_CREFER

# Installer les dépendances PHP
composer install

# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 2. Configuration Base de Données

Éditer le fichier `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=crefer_db
DB_USERNAME=postgres
DB_PASSWORD=password
```

### 3. Créer la Base de Données

```bash
# PostgreSQL
createdb crefer_db

# ou avec psql
psql -U postgres -c "CREATE DATABASE crefer_db;"
```

### 4. Exécuter les Migrations

```bash
php artisan migrate
```

### 5. Remplir les Données (Optionnel)

```bash
php artisan db:seed
```

---

## 🎯 Endpoints de l'API

Tous les endpoints sont préfixés par `/api/v1/`

### Format de Base

```
GET    /resource           # Récupérer tous
POST   /resource           # Créer un nouveau
GET    /resource/{id}      # Afficher un
PUT    /resource/{id}      # Mettre à jour
DELETE /resource/{id}      # Supprimer
```

### Resources Disponibles

#### **Gestion Académique** 📚

```bash
# Cycles
GET    /api/v1/cycles              # Lister
POST   /api/v1/cycles              # Créer
GET    /api/v1/cycles/{id}         # Détail
PUT    /api/v1/cycles/{id}         # Modifier
DELETE /api/v1/cycles/{id}         # Supprimer

# Classrooms
GET    /api/v1/classrooms
POST   /api/v1/classrooms
...

# Courses
GET    /api/v1/courses
POST   /api/v1/courses
...

# Academic Years
GET    /api/v1/academic-years
POST   /api/v1/academic-years
...

# Hours (créneaux)
GET    /api/v1/hours
POST   /api/v1/hours
...
```

#### **Gestion des Profils** 👥

```bash
# Profiles (Étudiants, Professeurs, Admins)
GET    /api/v1/profiles
POST   /api/v1/profiles
GET    /api/v1/profiles/{id}
PUT    /api/v1/profiles/{id}
DELETE /api/v1/profiles/{id}

# Profile Academic Years
GET    /api/v1/profile-academic-years
POST   /api/v1/profile-academic-years
...
```

#### **Suivi Académique** 📋

```bash
# Attendances (Présences)
GET    /api/v1/attendances
POST   /api/v1/attendances
GET    /api/v1/attendances/{id}
PUT    /api/v1/attendances/{id}
DELETE /api/v1/attendances/{id}

# Practices (Travaux Pratiques)
GET    /api/v1/practices
POST   /api/v1/practices
...

# Student Events (Événements)
GET    /api/v1/student-events
POST   /api/v1/student-events
...
```

#### **Administration** ⚙️

```bash
# Permissions
GET    /api/v1/permissions
POST   /api/v1/permissions
...

# Internships (Stages)
GET    /api/v1/internships
POST   /api/v1/internships
...
```

#### **E-commerce** 🛍️

```bash
# Products
GET    /api/v1/products
POST   /api/v1/products
...

# Settings
GET    /api/v1/settings
POST   /api/v1/settings
...
```

---

## 📝 Exemples de Requêtes

### Créer un Cycle

```bash
curl -X POST http://localhost:8000/api/v1/cycles \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Cycle L1 2025-2026",
    "start_date": "2025-09-01",
    "end_date": "2026-06-30",
    "description": "Premier cycle de formation"
  }'
```

**Réponse (201)**:
```json
{
  "id": 1,
  "name": "Cycle L1 2025-2026",
  "start_date": "2025-09-01",
  "end_date": "2026-06-30",
  "description": "Premier cycle de formation",
  "created_at": "2025-12-31T10:00:00.000000Z",
  "updated_at": "2025-12-31T10:00:00.000000Z"
}
```

### Créer une Salle de Classe

```bash
curl -X POST http://localhost:8000/api/v1/classrooms \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Salle A101",
    "description": "Salle multimédia"
  }'
```

### Créer un Profil Étudiant

```bash
curl -X POST http://localhost:8000/api/v1/profiles \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Jean",
    "last_name": "Dupont",
    "email": "jean.dupont@crefer.com",
    "phone": "+229 90123456",
    "user_type": "student",
    "cycle_id": 1,
    "classroom_id": 1,
    "sex": "M",
    "dob": "2005-01-15",
    "pob": "Cotonou",
    "nationality": "Bénin",
    "address": {
      "street": "123 Rue Principale",
      "city": "Cotonou",
      "zipcode": "01BP123"
    },
    "emergency": {
      "contact_name": "Marie Dupont",
      "phone": "+229 90654321",
      "relationship": "Mère"
    }
  }'
```

### Enregistrer une Présence

```bash
curl -X POST http://localhost:8000/api/v1/attendances \
  -H "Content-Type: application/json" \
  -d '{
    "date": "2025-12-31",
    "target_id": 1,
    "course_id": 1,
    "is_student": true,
    "is_for_day": true,
    "is_late": false,
    "notes": "Présent"
  }'
```

### Récupérer un Profil avec Relations

```bash
curl -X GET http://localhost:8000/api/v1/profiles/1
```

**Réponse**:
```json
{
  "id": 1,
  "first_name": "Jean",
  "last_name": "Dupont",
  "email": "jean.dupont@crefer.com",
  "user_type": "student",
  "cycle": {
    "id": 1,
    "name": "Cycle L1 2025-2026"
  },
  "classroom": {
    "id": 1,
    "name": "Salle A101"
  },
  "profile_academic_years": [...],
  "attendances": [...],
  "student_events": [...]
}
```

---

## 🛠️ Commandes Utiles

```bash
# Démarrer le serveur de développement
php artisan serve

# Exécuter les migrations
php artisan migrate

# Revenir à la version précédente
php artisan migrate:rollback

# Rafraîchir la base de données
php artisan migrate:refresh

# Remplir la base avec des données test
php artisan db:seed

# Créer un contrôleur API
php artisan make:controller API/NomController --api

# Créer un modèle avec migration
php artisan make:model NomModel -m

# Générer des factories
php artisan make:factory NomFactory --model=NomModel
```

---

## 📊 Structure du Projet

```
GESTION_ETUDIANT_CREFER/
├── app/
│   ├── Models/                 # Modèles Eloquent
│   ├── Http/Controllers/       # Contrôleurs API
│   ├── Exceptions/
│   ├── Providers/
│   └── ...
├── database/
│   ├── migrations/             # Schémas de DB
│   ├── seeders/                # Données d'initialisation
│   └── factories/              # Factories pour tests
├── routes/
│   ├── api.php                 # Routes API
│   ├── web.php                 # Routes web (frontend)
│   └── ...
├── resources/
│   ├── js/                     # Fichiers JavaScript/Vue
│   ├── css/                    # Styles
│   └── views/                  # Vues Blade
├── storage/
│   ├── app/                    # Fichiers uploadés
│   ├── logs/                   # Logs
│   └── ...
├── tests/
│   ├── Unit/                   # Tests unitaires
│   └── Feature/                # Tests d'intégration
├── .env                        # Configuration d'environnement
├── composer.json
├── artisan
└── README.md
```

---

## 🔐 Authentification

### Sanctum (API Token)

```bash
# Générer un token pour un utilisateur
php artisan tinker

# Dans la console Tinker:
$user = App\Models\User::find(1);
$user->createToken('API Token')->plainTextToken;
```

### Utiliser le Token

```bash
curl -X GET http://localhost:8000/api/v1/profiles \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## 🐛 Dépannage

### Erreur: "Base de données non trouvée"
```bash
# Créer la base manuellement
createdb crefer_db

# Puis exécuter les migrations
php artisan migrate
```

### Erreur: "Table does not exist"
```bash
# Vérifier l'ordre des migrations
php artisan migrate:refresh
```

### Erreur de Permission
```bash
# Vérifier les droits sur storage et bootstrap
chmod -R 755 storage bootstrap/cache
```

---

## 📚 Ressources Complémentaires

- [Documentation Laravel](https://laravel.com/docs)
- [Laravel API Documentation](https://laravel.com/docs/routing#api-routes)
- [Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)
- [API Resources](https://laravel.com/docs/eloquent-resources)

---

## 👨‍💻 Support Développement

**Pour ajouter une nouvelle fonctionnalité:**

1. Créer une migration: `php artisan make:migration nom`
2. Créer un modèle: `php artisan make:model Nom`
3. Créer un contrôleur: `php artisan make:controller NomController --api`
4. Ajouter les routes dans `routes/api.php`
5. Tester avec Postman ou cURL

---

**Bon développement! 🚀**
