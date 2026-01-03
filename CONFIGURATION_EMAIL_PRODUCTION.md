# Configuration Email pour Production

## 📧 Sélectionner votre Provider Email

### Option 1: Gmail (Recommandé - Gratuit)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Gestion Étudiants CREFER"
```

**Étapes**:
1. Activer l'authentification 2FA sur Gmail
2. Générer un [mot de passe d'application](https://myaccount.google.com/apppasswords)
3. Utiliser ce mot de passe dans MAIL_PASSWORD

---

### Option 2: SendGrid (Professionnel)

```env
MAIL_MAILER=sendgrid
SENDGRID_API_KEY=SG.xxxxxxxxxxxxxxxxxxxxx
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants CREFER"
```

**Installation**:
```bash
composer require sendgrid/sendgrid
```

---

### Option 3: Mailgun (Fiable)

```env
MAIL_MAILER=mailgun
MAILGUN_SECRET=key-xxx
MAILGUN_DOMAIN=mg.example.com
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants CREFER"
```

---

### Option 4: SMTP Personnalisé

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.votre-serveur.com
MAIL_PORT=587
MAIL_USERNAME=votre-utilisateur
MAIL_PASSWORD=votre-mot-passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants CREFER"
```

---

## 🧪 Test d'Email

### Test Simple

```bash
php artisan tinker

# Importer la notification
use App\Notifications\ResetPasswordNotification;
use App\Models\User;

# Obtenir un utilisateur
$user = User::first();

# Envoyer la notification
$user->notify(new ResetPasswordNotification('test-token'));
```

### Test de Réinitialisation Complète

```bash
# 1. Aller à http://localhost/forgot-password
# 2. Entrer votre email
# 3. Vérifier l'email reçu
# 4. Cliquer le lien
# 5. Entrer un nouveau mot de passe
```

---

## 🔐 Sécurité Email

✅ Utiliser HTTPS obligatoirement  
✅ Ne pas afficher les mots de passe dans les logs  
✅ Chiffrer les données sensibles  
✅ Monitorer les tentatives de réinitialisation  
✅ Implémenter le rate limiting  

---

**Dernière mise à jour**: 3 janvier 2026
