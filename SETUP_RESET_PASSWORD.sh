#!/bin/bash

# ============================================================================
# Script de Configuration & Test - Réinitialisation de Mot de Passe
# ============================================================================

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║  Configuration: Réinitialisation de Mot de Passe              ║"
echo "║  GESTION ÉTUDIANTS CREFER - 3 janvier 2026                   ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

# ============================================================================
# ÉTAPE 1: Vérifier les Migrations
# ============================================================================

echo "📦 [ÉTAPE 1] Vérification des Migrations..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Lister les tables créées
echo ""
echo "✓ Table 'password_resets' doit être créée"
echo "  - email (string, primary)"
echo "  - token (string)"
echo "  - created_at (timestamp)"
echo ""

# ============================================================================
# ÉTAPE 2: Configurer l'Email
# ============================================================================

echo "📧 [ÉTAPE 2] Configuration de l'Email..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "Choisir une option:"
echo ""
echo "  1️⃣  Gmail (Recommandé)"
echo "      MAIL_MAILER=smtp"
echo "      MAIL_HOST=smtp.gmail.com"
echo "      MAIL_PORT=587"
echo "      MAIL_USERNAME=votre-email@gmail.com"
echo "      MAIL_PASSWORD=mot-passe-app"
echo "      MAIL_ENCRYPTION=tls"
echo ""
echo "  2️⃣  MailPit (Développement Local)"
echo "      MAIL_MAILER=smtp"
echo "      MAIL_HOST=mailpit"
echo "      MAIL_PORT=1025"
echo ""
echo "  3️⃣  Log (Développement - Plus Simple)"
echo "      MAIL_MAILER=log"
echo ""
echo "  ❌ INTERDIT: 'null' ou vide (ne fonctionnera pas)"
echo ""

# ============================================================================
# ÉTAPE 3: Fichiers Modifiés/Créés
# ============================================================================

echo "📁 [ÉTAPE 3] Fichiers Créés/Modifiés..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "✅ CRÉÉS:"
echo "   • app/Notifications/ResetPasswordNotification.php"
echo "   • CONFIGURATION_RESET_PASSWORD.md"
echo "   • CONFIGURATION_EMAIL_PRODUCTION.md"
echo ""
echo "✏️  MODIFIÉS:"
echo "   • app/Models/User.php"
echo "   • app/Http/Controllers/Auth/PasswordResetLinkController.php"
echo "   • app/Http/Controllers/Auth/NewPasswordController.php"
echo "   • resources/views/auth/forgot-password.blade.php"
echo "   • resources/views/auth/reset-password.blade.php"
echo ""

# ============================================================================
# ÉTAPE 4: Tester en Développement
# ============================================================================

echo "🧪 [ÉTAPE 4] Test en Développement..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "OPTION A: Avec MailPit (Recommandé)"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "1. Configurer .env:"
echo "   MAIL_MAILER=smtp"
echo "   MAIL_HOST=mailpit"
echo "   MAIL_PORT=1025"
echo ""
echo "2. Lancer MailPit:"
echo "   mailpit"
echo ""
echo "3. Ouvrir http://localhost:1025"
echo ""
echo "4. Tester:"
echo "   • Aller à http://localhost/forgot-password"
echo "   • Entrer un email valide"
echo "   • Voir l'email dans MailPit"
echo "   • Cliquer le lien"
echo "   • Entrer un nouveau mot de passe"
echo "   • Vérifier la redirection vers login"
echo ""
echo ""
echo "OPTION B: Avec Log (Plus Simple)"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "1. Configurer .env:"
echo "   MAIL_MAILER=log"
echo ""
echo "2. Tester:"
echo "   • Aller à http://localhost/forgot-password"
echo "   • Entrer un email"
echo "   • Vérifier storage/logs/laravel.log"
echo "   • Copier manuellement le lien"
echo "   • Tester la réinitialisation"
echo ""

# ============================================================================
# ÉTAPE 5: Points de Contrôle
# ============================================================================

echo ""
echo "✅ [ÉTAPE 5] Points de Contrôle..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "  ✓ Route /forgot-password accessible"
echo "  ✓ Formulaire affiche sans erreurs"
echo "  ✓ Email envoyé après soumission"
echo "  ✓ Lien valide pendant 60 minutes"
echo "  ✓ Token invalide après 60 minutes"
echo "  ✓ Nouveau mot de passe accepté"
echo "  ✓ Ancien mot de passe ne fonctionne plus"
echo "  ✓ Redirection correcte après réinitialisation"
echo ""

# ============================================================================
# ÉTAPE 6: Production
# ============================================================================

echo "🚀 [ÉTAPE 6] Déploiement en Production..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "1. Choisir un provider (Gmail, SendGrid, etc.)"
echo "2. Configurer .env avec les bonnes valeurs"
echo "3. Configurer HTTPS obligatoirement"
echo "4. Tester avec un vrai compte"
echo "5. Monitorer les logs d'erreur"
echo ""

# ============================================================================
# AIDE & SUPPORT
# ============================================================================

echo ""
echo "❓ [AIDE & SUPPORT]..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "📖 Lire: CONFIGURATION_RESET_PASSWORD.md"
echo "📖 Lire: CONFIGURATION_EMAIL_PRODUCTION.md"
echo ""
echo "Problèmes courants:"
echo ""
echo "❌ 'Email not found in mail transport'"
echo "   → Vérifier MAIL_FROM_ADDRESS dans .env"
echo ""
echo "❌ 'SMTP connection failed'"
echo "   → Vérifier MAIL_HOST, MAIL_PORT, MAIL_USERNAME"
echo ""
echo "❌ 'Route /forgot-password not found'"
echo "   → Vérifier routes/auth.php"
echo ""
echo "❌ 'Email non reçu'"
echo "   → Vérifier logs: storage/logs/laravel.log"
echo "   → Vérifier dossier spam"
echo "   → Vérifier MAIL_FROM_NAME"
echo ""

# ============================================================================
# RÉSUMÉ FINAL
# ============================================================================

echo ""
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                    ✅ CONFIGURATION COMPLÈTE                   ║"
echo "║                                                                ║"
echo "║  Prochaines étapes:                                           ║"
echo "║  1. Modifier .env avec configuration email                    ║"
echo "║  2. Tester avec MailPit en développement                      ║"
echo "║  3. Déployer en production avec vrai serveur SMTP             ║"
echo "║  4. Tester complet: /forgot-password → email → réinitialisation║"
echo "║                                                                ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""
