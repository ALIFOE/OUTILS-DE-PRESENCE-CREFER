# Configuration: Réinitialisation de Mot de Passe

## 📋 Vue d'ensemble

Le système de réinitialisation de mot de passe a été entièrement configuré pour permettre aux utilisateurs de récupérer l'accès à leur compte en cas d'oubli de mot de passe.

---

## 🔄 Processus de Réinitialisation

### Étape 1: Demande de Réinitialisation
**URL**: `/forgot-password`

L'utilisateur:
1. Clique sur "Mot de passe oublié" depuis la page de connexion
2. Entre son adresse email
3. Reçoit un email avec un lien de réinitialisation

### Étape 2: Clic sur le Lien
L'utilisateur:
1. Reçoit un email contenant un lien sécurisé
2. Clique sur le lien (valide 60 minutes)
3. Est redirigé vers le formulaire de réinitialisation

### Étape 3: Nouvelle Entrée du Mot de Passe
**URL**: `/reset-password/{token}`

L'utilisateur:
1. Entre son nouvel mot de passe
2. Confirme le mot de passe
3. Valide le formulaire

### Étape 4: Confirmation
- Le mot de passe est mis à jour en base de données
- L'utilisateur est redirigé vers la page de connexion
- Il peut maintenant se connecter avec son nouveau mot de passe

---

## 📧 Configuration de l'Email

### Fichier `.env`

Les paramètres de mail doivent être configurés:

```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Gestion Étudiants"
```

### Options de Mailer:

**Développement Local**:
```env
MAIL_MAILER=log      # Logs les emails au lieu de les envoyer
```

**Production (Gmail)**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
```

**Production (SendGrid)**:
```env
MAIL_MAILER=sendgrid
SENDGRID_API_KEY=votre-clé-api
```

---

## 🔐 Fichiers Implémentés

### 1. **Contrôleurs**

#### PasswordResetLinkController.php
- `create()` - Affiche le formulaire "Mot de passe oublié"
- `store()` - Traite la demande et envoie l'email

#### NewPasswordController.php
- `create()` - Affiche le formulaire de réinitialisation
- `store()` - Valide et enregistre le nouveau mot de passe

### 2. **Notification Personnalisée**

#### ResetPasswordNotification.php
- Notification élégante en français
- Contient:
  - Bouton d'action "Réinitialiser le Mot de Passe"
  - Information d'expiration du lien (60 minutes)
  - Avertissement de sécurité
  - Branding de l'application

### 3. **Modèle User**

Ajout de la méthode:
```php
public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token));
}
```

### 4. **Vues**

#### forgot-password.blade.php
- Formulaire elegant de demande
- Validation côté client et serveur
- Messages de succès/erreur
- Design responsive

#### reset-password.blade.php
- Formulaire de saisie du nouveau mot de passe
- Email en lecture seule
- Validation des mots de passe
- Ajout d'icônes pour meilleur UX

---

## 🛣️ Routes

Toutes les routes sont dans `routes/auth.php`:

| Méthode | URL | Contrôleur | Nom de Route |
|---------|-----|------------|--------------|
| GET | `/forgot-password` | PasswordResetLinkController@create | password.request |
| POST | `/forgot-password` | PasswordResetLinkController@store | password.email |
| GET | `/reset-password/{token}` | NewPasswordController@create | password.reset |
| POST | `/reset-password` | NewPasswordController@store | password.store |

---

## ✅ Configuration à Faire

### 1. Vérifier la Migration
```bash
php artisan migrate
```

La table `password_resets` doit être créée.

### 2. Configurer l'Email

Modifier `.env` selon votre provider:

```bash
# Option 1: Log (développement)
MAIL_MAILER=log

# Option 2: SMTP Local (MailPit)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025

# Option 3: Gmail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-passe-app
MAIL_ENCRYPTION=tls
```

### 3. Tester le Système

```bash
# Lancer MailPit en développement
mailpit

# Ou configurer un vrai serveur SMTP
```

---

## 🔒 Sécurité

### Caractéristiques Sécurisées:

✅ **Tokens Sécurisés**: Utilise les tokens hashés de Laravel  
✅ **Expiration**: Liens valides 60 minutes  
✅ **Vérification Email**: Confirme la propriété du compte  
✅ **Hasher de Mot de Passe**: Utilise Bcrypt  
✅ **CSRF Protection**: Validation CSRF sur tous les formulaires  
✅ **Rate Limiting**: Limite les tentatives

### Recommandations:

- ✅ Utiliser HTTPS en production
- ✅ Configurer un vrai serveur SMTP (Gmail, SendGrid, etc.)
- ✅ Monitorer les logs de réinitialisation
- ✅ Implémenter 2FA pour sécurité accrue

---

## 🧪 Test en Développement

### Avec MailPit:

```bash
# 1. Démarrer MailPit
mailpit

# 2. Visiter http://localhost:1025 pour voir les emails

# 3. Configurer .env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025

# 4. Tester le formulaire
# - Aller à /forgot-password
# - Entrer un email existant
# - Vérifier MailPit pour l'email reçu
# - Cliquer le lien et réinitialiser
```

### Avec Log (Même Machine):

```bash
# .env
MAIL_MAILER=log

# Vérifier storage/logs/laravel.log pour voir les emails
tail -f storage/logs/laravel.log
```

---

## 📝 Personnalisation

### Changer le Message Email:

Modifier `app/Notifications/ResetPasswordNotification.php`:

```php
public function toMail(object $notifiable): MailMessage
{
    return (new MailMessage)
        ->subject('Votre Titre Personnalisé')
        ->greeting('Salut,')
        ->line('Votre message personnalisé...')
        // ...
}
```

### Changer l'Expiration du Token:

Modifier `config/auth.php`:

```php
'passwords' => [
    'users' => [
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 120,  // en minutes
        'throttle' => 60, // en secondes
    ],
],
```

---

## 🐛 Dépannage

| Problème | Solution |
|----------|----------|
| Email non reçu | Vérifier `.env` MAIL_* | Vérifier les logs | Tester avec Mailpit |
| Lien expiré | Vérifier config/auth.php expire | Augmenter la durée |
| Email incorrect | Vérifier MAIL_FROM_ADDRESS | Vérifier MAIL_FROM_NAME |
| Erreur "Route not found" | Vérifier routes/auth.php | Vérifier les noms de route |
| Mot de passe non mis à jour | Vérifier migrations ont été exécutées | Vérifier les validations |

---

## 📧 Exemple d'Email Reçu

```
Subject: Réinitialisation du Mot de Passe

Bonjour,

Vous recevez cet e-mail car nous avons reçu une demande de 
réinitialisation de mot de passe pour votre compte.

[BOUTON] Réinitialiser le Mot de Passe

Ce lien de réinitialisation expirera dans 60 minutes.

Si vous n'avez pas demandé une réinitialisation de mot de passe, 
veuillez ignorer cet e-mail.

Cordialement,
© 2026 Gestion Étudiants. Tous droits réservés.
```

---

## 🚀 Prochaines Étapes

- [ ] Tester le système en développement avec Mailpit
- [ ] Configurer le serveur SMTP en production
- [ ] Implémenter l'authentification 2FA
- [ ] Ajouter des logs d'audit pour réinitialisation
- [ ] Implémenter les notifications SMS
- [ ] Ajouter les limitations de débit

---

**Dernière mise à jour**: 3 janvier 2026
