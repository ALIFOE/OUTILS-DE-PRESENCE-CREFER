# 🚀 Configuration Email Rapide

Choisir une option et copier dans `.env`:

---

## 🛠️ Option 1: Développement - Log (Plus Simple)

Pas besoin de serveur, les emails vont dans les logs:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Gestion Étudiants"
```

**Vérifier**: `storage/logs/laravel.log`

---

## 🛠️ Option 2: Développement - MailPit

Visualiser les emails dans une interface:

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

**Lancer**: `mailpit`  
**Voir**: http://localhost:1025

---

## 🛠️ Option 3: Production - Gmail (Gratuit)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Gestion Étudiants"
```

**Étapes**:
1. Activer 2FA: https://myaccount.google.com/security
2. Générer mot de passe app: https://myaccount.google.com/apppasswords
3. Utiliser ce mot de passe ci-dessus

---

## 🛠️ Option 4: Production - SendGrid

```env
MAIL_MAILER=sendgrid
SENDGRID_API_KEY=SG.votre-clé-api
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants"
```

**Installation**: `composer require sendgrid/sendgrid`

---

## 🛠️ Option 5: Production - Mailgun

```env
MAIL_MAILER=mailgun
MAILGUN_SECRET=key-votre-clé
MAILGUN_DOMAIN=mg.example.com
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants"
```

---

## 🛠️ Option 6: Production - SMTP Custom

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.votre-serveur.com
MAIL_PORT=587
MAIL_USERNAME=votre-utilisateur
MAIL_PASSWORD=votre-mot-passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Gestion Étudiants"
```

---

## ✅ Après Configuration

```bash
# Redémarrer le serveur
php artisan serve

# Tester
# 1. Aller à http://localhost/forgot-password
# 2. Entrer un email valide
# 3. Vérifier que vous recevez un email
# 4. Cliquer le lien et réinitialiser
```

---

**Recommandé**: Gmail pour production (gratuit, fiable, simple)
