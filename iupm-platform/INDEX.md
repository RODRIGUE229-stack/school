# 📖 IUPM Platform - Index de Documentation

## 🎯 Point de Départ

Commencez ici: [QUICK_START.md](QUICK_START.md)

---

## 📚 Documentation Complète

### Guides Rapides
- **[QUICK_START.md](QUICK_START.md)** - Démarrage en 3 étapes ⚡
- **[COMPLETION_SUMMARY.txt](COMPLETION_SUMMARY.txt)** - Résumé visuel complet
- **[CHECKLIST.txt](CHECKLIST.txt)** - Checklist de configuration

### Guides Détaillés
- **[SETUP_COMPLETE.md](SETUP_COMPLETE.md)** - Guide complet de configuration
- **[FINALIZATION_REPORT.md](FINALIZATION_REPORT.md)** - Rapport détaillé de finalisation
- **[API.md](API.md)** - Documentation complète de l'API REST
- **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** - Résumé du projet
- **[README.md](README.md)** - Informations générales

---

## 🔧 Scripts Utilitaires

### Configuration
```bash
# Configurer les mots de passe
php setup_passwords.php

# Vérifier la configuration
php verify_setup.php

# Tester la configuration
php test_setup.php
```

### Démarrage
```bash
# Windows (utiliser XAMPP Control Panel OU)
php -S localhost:8000

# Ou utiliser le script de démarrage
START_PROJECT.bat
```

### Tests API
```bash
# PowerShell (Windows)
.\test-api.ps1

# Bash (Linux/Mac)
./test-api.sh
```

---

## 📋 Contenu du Projet

### Frontend
- `frontend/index.html` - Page d'accueil publique
- `frontend/admin.html` - Panneau administrateur
- `frontend/css/style.css` - Feuilles de style
- `frontend/js/main.js` - JavaScript frontend

### Backend
- `backend/api.php` - API REST
- `backend/config.php` - Configuration
- `backend/functions.php` - Fonctions utilitaires
- `backend/uploads/` - Répertoire des fichiers

### Base de Données
- `database/iupm.sql` - Schéma principal
- `database/test_data.sql` - Données de test

---

## 🔐 Identifiants d'Accès

### Admin Principal
```
Username: admin
Password: AdminSecure2024!
Email: admin@iupm.com
```

### Autres Comptes
```
coordinateur / Coord2024Secure@
gestionnaire / Gestion2024@Secure
```

---

## 🌐 Accès aux Pages

### Frontend
```
Accueil:        http://localhost:8000/school/iupm-platform/frontend/
Admin Panel:    http://localhost:8000/school/iupm-platform/frontend/admin.html
```

### API
```
Base:           http://localhost:8000/school/iupm-platform/backend/api.php
Exemple:        ?action=get_epreuves
```

---

## ✅ Vérification

Tous les tests sont passés:
```
✅ PHP 8.2.12
✅ MySQL 10.4.32-MariaDB
✅ Database: iupm_platform
✅ Tables: 9/9
✅ Records: 64
✅ Admins: 3/3
✅ Configuration: Complète
```

Vérifier à tout moment:
```bash
php verify_setup.php
```

---

## 📝 Fichiers Importants

| Fichier | Description | Priorité |
|---------|-------------|----------|
| QUICK_START.md | Démarrage rapide | ⭐⭐⭐ |
| verify_setup.php | Vérification | ⭐⭐⭐ |
| API.md | Documentation API | ⭐⭐ |
| FINALIZATION_REPORT.md | Rapport complet | ⭐⭐ |
| SETUP_COMPLETE.md | Configuration | ⭐ |

---

## 🆘 Dépannage

### Erreur: "Connection refused"
→ Vérifier que MySQL est démarré
→ Voir: SETUP_COMPLETE.md → "Troubleshooting"

### Erreur: "404 Not Found"
→ Vérifier le port (8000)
→ Vérifier les chemins

### Erreur: "Invalid credentials"
→ Utiliser les credentials exacts
→ Vérifier la casse (sensible)

Pour plus: Voir FINALIZATION_REPORT.md

---

## 📞 Support

Pour chaque type de problème:
- **Configuration**: Lire SETUP_COMPLETE.md
- **API**: Consulter API.md
- **Sécurité**: Voir FINALIZATION_REPORT.md
- **Démarrage**: Consulter QUICK_START.md

---

## 🎯 Prochaines Étapes

1. ✅ Lire QUICK_START.md
2. ✅ Démarrer le serveur
3. ✅ Se connecter avec admin/AdminSecure2024!
4. ✅ Tester les fonctionnalités
5. ✅ Consulter API.md pour développer

---

## 📅 Information de Configuration

- **Date**: 11 Décembre 2025
- **Environnement**: Windows XAMPP
- **PHP**: 8.2.12
- **MySQL**: 10.4.32-MariaDB
- **Charset**: UTF-8 MB4
- **Status**: ✅ Complètement Finalisé

---

**Bienvenue dans IUPM Platform! 🚀**
