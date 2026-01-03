# 🚀 INSTALLATION ET CONFIGURATION FINALE

**Dernière mise à jour**: 31 décembre 2025

---

## ⚡ Installation en 5 Minutes

### Étape 1: Préparation
```bash
cd GESTION_ETUDIANT_CREFER

# Installer les dépendances
composer install

# Copier la configuration
cp .env.example .env

# Générer la clé
php artisan key:generate
```

### Étape 2: Base de Données

**Avec PostgreSQL**:
```bash
createdb crefer_db
```

**Avec MySQL**:
```bash
mysql -u root -p -e "CREATE DATABASE crefer_db;"
```

**Configurer `.env`**:
```env
DB_CONNECTION=pgsql      # ou mysql
DB_HOST=127.0.0.1
DB_PORT=5432             # 3306 pour MySQL
DB_DATABASE=crefer_db
DB_USERNAME=postgres     # root pour MySQL
DB_PASSWORD=password     # votre mot de passe
```

### Étape 3: Migrations
```bash
php artisan migrate
```

### Étape 4: Démarrer
```bash
php artisan serve
```

**API disponible**: `http://localhost:8000/api/v1/`

---

## 📋 Vérification Post-Installation

### 1️⃣ Tester les Migrations

```bash
php artisan tinker

# Vérifier les tables
>>> DB::table('st_cycles')->count()
>>> DB::table('profiles')->count()
```

### 2️⃣ Tester les Routes

```bash
# Tester dans un navigateur ou avec curl
curl http://localhost:8000/api/v1/cycles

# Résultat attendu:
# []  (tableau JSON vide)
```

### 3️⃣ Créer des Données Test

```bash
php artisan tinker

# Créer un cycle
>>> App\Models\Cycle::create(['name' => 'Test Cycle'])
>>> App\Models\Classroom::create(['name' => 'Test Class'])
>>> App\Models\Course::create(['name' => 'Test Course', 'code' => 'TST101'])

# Vérifier
>>> exit
curl http://localhost:8000/api/v1/cycles
```

---

## 🛠️ Configuration Optionnelle

### Authentification Sanctum

```bash
# Installer Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Exécuter les migrations
php artisan migrate
```

Ajouter le middleware dans `routes/api.php`:
```php
Route::middleware('auth:sanctum')->group(function () {
    // Routes protégées
});
```

### CORS (Pour Frontend)

Éditer `config/cors.php`:
```php
'allowed_origins' => ['http://localhost:3000', 'http://localhost:8080'],
'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
```

### Rate Limiting

Dans `routes/api.php`:
```php
Route::middleware('throttle:60,1')->group(function () {
    // Routes avec limite
});
```

---

## 📊 Structure des Fichiers

```
GESTION_ETUDIANT_CREFER/
├── app/
│   ├── Models/                 # ✅ 14 modèles
│   ├── Http/Controllers/       # ✅ 14 contrôleurs
│   └── ...
├── database/
│   ├── migrations/             # ✅ 14 migrations
│   └── seeders/
├── routes/
│   ├── api.php                 # ✅ Routes v1 configurées
│   └── web.php
├── .env                        # ✅ À configurer
├── composer.json
└── artisan
```

---

## ✅ Checklist d'Installation

- [ ] `composer install` exécuté
- [ ] `.env` configuré avec DB
- [ ] Base de données créée
- [ ] Migrations exécutées (`php artisan migrate`)
- [ ] `php artisan serve` lancé
- [ ] Test `curl http://localhost:8000/api/v1/cycles`
- [ ] Réponse JSON `[]` reçue

---

## 🔍 Dépannage

### Erreur: "SQLSTATE[08006]"
```bash
# Vérifier la base de données
createdb crefer_db

# Ou vérifier les credentials dans .env
```

### Erreur: "No database selected"
```bash
# Vérifier que la base existe
php artisan migrate --database=pgsql
```

### Erreur: "Unknown authentication method"
```bash
# Mettre à jour les credentials PostgreSQL
# ou utiliser MySQL à la place
```

---

## 🎯 Commandes Essentielles

```bash
# Démarrage
php artisan serve                     # Lancer le serveur

# Base de données
php artisan migrate                   # Exécuter les migrations
php artisan migrate:refresh           # Recommencer les migrations
php artisan migrate:rollback          # Revenir en arrière
php artisan db:seed                   # Remplir avec données

# Debugging
php artisan tinker                    # Console interactive
php artisan optimize                  # Optimiser l'appli
php artisan config:cache             # Cacher la config

# Clean up
php artisan cache:clear              # Vider le cache
php artisan route:clear              # Vider le cache des routes
php artisan view:clear               # Vider le cache des vues

# Développement
php artisan make:model NomModel      # Créer un modèle
php artisan make:controller NomCtrl   # Créer un contrôleur
php artisan make:migration nom_table  # Créer une migration
```

---

## 📚 Fichiers de Documentation

1. **RESUME_REFACTORISATION.md** - Vue d'ensemble complète
2. **INTEGRATION_BACKEND_COMPLETE.md** - Détails techniques
3. **GUIDE_DEMARRAGE_API.md** - Guide d'utilisation API
4. **DIAGRAMME_RELATIONS.md** - Schéma des relations
5. **CHECKLIST_POST_INTEGRATION.md** - Validations et prochaines étapes
6. **api_examples.sh** - Exemples cURL
7. **postman_collection.json** - Collection Postman

---

## 🔗 Intégration Frontend

### Pour une API depuis Vue.js/React:

```javascript
// Configuration Axios
const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
});

// Exemples
api.get('/cycles')                    // GET
api.post('/profiles', data)           // POST
api.put('/profiles/1', data)         // PUT
api.delete('/profiles/1')            // DELETE
```

### Configuration CORS pour frontend:

Éditer `config/cors.php`:
```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['http://localhost:3000'],
'allowed_methods' => ['*'],
```

---

## 🔐 Sécurité - Recommandations

1. **Authentification**: Ajouter Sanctum tokens
2. **HTTPS**: En production, toujours utiliser HTTPS
3. **Rate Limiting**: Activer les limites de requêtes
4. **CORS**: Whitelist les domaines approuvés
5. **Validation**: Toujours valider les entrées
6. **Logs**: Monitorer les logs pour anomalies

---

## 📈 Prochaines Étapes

### Court Terme
```bash
# 1. Activer l'authentification
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 2. Créer les tests
php artisan make:test AttendanceControllerTest

# 3. Ajouter les seeders
php artisan db:seed
```

### Moyen Terme
- [ ] Ajouter relations Many-to-Many
- [ ] Filtres et recherche avancés
- [ ] Documentation Swagger
- [ ] Tests unitaires complets

### Long Terme
- [ ] Cache Redis
- [ ] Background jobs
- [ ] WebSockets (événements en temps réel)
- [ ] Mobile app integration

---

## 📞 Support et Ressources

### Commandes Utiles
```bash
# Voir toutes les routes
php artisan route:list

# Vérifier la santé de l'appli
php artisan env

# Diagnostic
php artisan about
```

### Ressources
- [Laravel Docs](https://laravel.com/docs)
- [Laravel API](https://laravel.com/api)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

---

## 🎉 Félicitations!

Vous avez installé avec succès le backend refactorisé de **GESTION CREFER**!

**Prochaine étape**: Consulter `GUIDE_DEMARRAGE_API.md` pour apprendre à utiliser l'API.

---

**Bon développement! 🚀**
