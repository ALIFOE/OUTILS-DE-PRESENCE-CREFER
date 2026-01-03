# GESTION CREFER 📚

> **Système Complet de Gestion des Étudiants et Suivi de Présence**

Bienvenue dans **GESTION CREFER**, une application web professionnelle conçue pour l'École de Formation Professionnelle **CREFER**. 

Ce système permet de gérer efficacement les informations des étudiants, les cours, les séances de classe et le suivi de la présence.

---

## ✨ Caractéristiques Principales

### 👥 Gestion des Étudiants
- Créer, modifier, consulter, supprimer des profils d'étudiants
- Enregistrer les informations complètes (nom, email, téléphone, adresse, etc.)
- Voir l'historique d'inscription aux cours
- Consulter les rapports de présence personnalisés

### 📖 Gestion des Cours
- Gérer les cours (création, modification, suppression)
- Inscrire/désinscrire les étudiants aux cours
- Voir la liste complète des étudiants par cours
- Consulter les séances associées

### 🎓 Gestion des Séances
- Créer des séances de classe avec date/heure/lieu
- Planifier les sessions pour chaque cours
- Organiser le calendrier académique

### 📋 Suivi de la Présence
- **Enregistrement quotidien** : Marquer les étudiants présents/absents/en retard/excusés
- **Enregistrement en masse** : Traiter plusieurs étudiants à la fois
- **Rapports par étudiant** : Taux de présence par cours
- **Rapports par cours** : Statistiques détaillées par séance
- **Filtrage temporel** : Par jour, semaine, mois, année

### 📊 Tableau de Bord
- Vue d'ensemble des statistiques clés
- Affichage des derniers ajouts
- Indicateurs de tendance

### 🔐 Sécurité
- Authentification robuste
- Deux rôles (Administrateur et Utilisateur)
- Contrôle d'accès par profil
- Protection CSRF
- Validation complète

---

## 🚀 Démarrage Rapide

### Prérequis
- PHP 8.0 ou supérieur
- MySQL 5.7 ou supérieur
- Composer

### Installation (5 minutes)

```bash
cd c:\Users\conce\Desktop\GESTION_ETUDIANT_CREFER
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

### Accès
- **URL** : http://localhost:8000
- **Admin** : admin@crefer.com / password
- **User** : user@crefer.com / password

📖 **Pour les détails** → Consultez **INSTALLATION_RAPIDE.md**

---

## 📚 Documentation

| Document | Description |
|----------|-------------|
| **INSTALLATION_RAPIDE.md** | Guide installation pas à pas |
| **GUIDE_DEMARRAGE.md** | Guide utilisateur complet |
| **DOCUMENTATION.md** | Documentation technique |
| **RESUME_PROJET.md** | Vue d'ensemble du projet |
| **PROCHAINES_ETAPES.md** | Roadmap et améliorations |
| **PROJET_FINALISE.md** | Résumé de livraison |

---

## 🛠️ Stack Technologique

- **PHP 8.0+** - Langage backend
- **Laravel 9.x** - Framework web
- **MySQL 5.7+** - Base de données
- **Bootstrap 5** - Framework CSS
- **Eloquent ORM** - ORM Laravel

---

## 📊 Statistiques

```
Modèles:             5 (User, Student, Course, ClassSession, Attendance)
Contrôleurs:         5 (Dashboard, Student, Course, ClassSession, Attendance)
Vues:                14+ (Blade templates avec Bootstrap 5)
Migrations:          6 (Base de données complète)
Routes:              30+ (Web routes configurées)
Lignes de code:      2500+
Statut:              ✅ Complètement opérationnel
```

---

## 🎯 Fonctionnalités Clés

✅ Gestion CRUD complète des entités  
✅ Authentification et rôles  
✅ Relations Eloquent complexes  
✅ Validation côté serveur  
✅ Interface responsive Bootstrap 5  
✅ Rapports détaillés  
✅ Tableau de bord statistique  
✅ Seeders de test  
✅ Documentation complète  

---

## 🔐 Sécurité

- ✅ Authentification robuste
- ✅ Hachage bcrypt
- ✅ Protection CSRF
- ✅ Validation complète
- ✅ Contrôle d'accès par rôle
- ✅ Sessions sécurisées

---

<div align="center">

## 🎉 Prêt à Démarrer?

→ Consultez **INSTALLATION_RAPIDE.md** pour commencer en 5 minutes

**Version**: 1.0.0 | **Statut**: ✅ Production Ready

</div>

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
