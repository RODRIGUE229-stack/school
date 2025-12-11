# 🚀 IUPM Platform - Guide Rapide de Démarrage

## ⚡ En 3 Étapes

### 1️⃣ Démarrer MySQL
```powershell
# Via XAMPP Control Panel OU directement:
# MySQL devrait être déjà en cours d'exécution
```

### 2️⃣ Lancer le Serveur
```bash
cd C:\xampp\htdocs\school\iupm-platform
php -S localhost:8000
```

### 3️⃣ Accéder au Projet
```
Frontend:  http://localhost:8000/school/iupm-platform/frontend/
Admin:     http://localhost:8000/school/iupm-platform/frontend/admin.html
```

---

## 🔐 Credentials

**Admin Principal:**
- Username: `admin`
- Password: `AdminSecure2024!`

**Autres Comptes:**
- `coordinateur` / `Coord2024Secure@`
- `gestionnaire` / `Gestion2024@Secure`

---

## ✅ Vérifier la Configuration

```bash
php verify_setup.php
```

Résultat attendu: **7/7 tests réussis ✓**

---

## 📁 Fichiers Importants

| Fichier | Description |
|---------|-------------|
| `backend/api.php` | API REST |
| `backend/config.php` | Configuration DB |
| `frontend/index.html` | Page d'accueil |
| `frontend/admin.html` | Admin Panel |
| `database/iupm.sql` | Schéma de base |

---

## 🗄️ Base de Données

**Connexion:**
```
Host: localhost
User: root
Password: (empty)
Database: iupm_platform
```

**Données:**
- 3 Admins
- 8 Licences
- 12 Filières
- 18 Matières
- 8 Épreuves de Test

---

## 🔧 Troubleshooting

| Problème | Solution |
|----------|----------|
| "Connection refused" | Démarrer MySQL |
| "404 Not Found" | Vérifier le port (8000) |
| "Permission denied" | Vérifier permissions uploads/ |
| "Invalid credentials" | Vérifier username/password |

---

## 📚 Documentation Complète

- [FINALIZATION_REPORT.md](FINALIZATION_REPORT.md) - Rapport complet
- [SETUP_COMPLETE.md](SETUP_COMPLETE.md) - Guide détaillé
- [API.md](API.md) - Documentation API
- [README.md](README.md) - Informations générales

---

**C'est prêt! Commencez à développer. 🎉**
