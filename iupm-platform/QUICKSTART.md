# 🚀 IUPM Platform - Guide de démarrage rapide

## 1️⃣ Installation rapide (< 5 minutes)

### Windows
```bash
cd c:\Users\HP\Desktop\school\iupm-platform
install.bat
```

### Linux/Mac
```bash
cd ~/Desktop/school/iupm-platform
bash install.sh
```

---

## 2️⃣ Configuration de la base de données

### Option 1 : Ligne de commande
```bash
mysql -u root -p < database/iupm.sql
```

### Option 2 : phpMyAdmin
1. Ouvrez phpMyAdmin sur `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données : `iupm_platform`
3. Allez dans l'onglet "Importer"
4. Sélectionnez le fichier `database/iupm.sql`
5. Cliquez sur "Exécuter"

---

## 3️⃣ Lancer le serveur

### Option 1 : Serveur intégré PHP (recommandé pour développement)
```bash
php -S localhost:8000
```

### Option 2 : Apache/Nginx
Configurez votre serveur pour pointer vers le dossier `iupm-platform`

---

## 4️⃣ Vérifier l'installation

Ouvrez dans votre navigateur :
```
http://localhost:8000/test.php
```

Vous devriez voir une page verte ✅ si tout est correct.

---

## 5️⃣ Accéder à l'application

### 🎓 Interface Étudiants (publique)
```
http://localhost:8000/frontend/index.html
```

### 🔐 Interface Administrateur (sécurisée)
```
http://localhost:8000/frontend/admin.html
```

**Identifiants par défaut :**
- Utilisateur : `admin`
- Mot de passe : `admin123`

⚠️ **Changez ces identifiants immédiatement après le premier login!**

---

## 6️⃣ Premier test

### Étape 1 : Visiter la page publique
1. Ouvrez `http://localhost:8000/frontend/index.html`
2. Vous devriez voir la liste des épreuves (elle sera vide initialement)

### Étape 2 : Vous connecter en tant qu'admin
1. Ouvrez `http://localhost:8000/frontend/admin.html`
2. Entrez les identifiants `admin / admin123`

### Étape 3 : Ajouter une épreuve de test
1. Dans le dashboard admin, allez à "Ajouter une épreuve"
2. Sélectionnez :
   - Licence : "Licence Informatique"
   - Filière : "Informatique Générale"
   - Matière : "Algorithmique"
   - Type : "Examen"
   - Semestre : "Semestre 1"
   - Année : "2024"
3. Titre : "Test d'Algorithmique"
4. Uploadez un fichier PDF
5. Cliquez sur "Ajouter l'épreuve"

### Étape 4 : Vérifier sur la page publique
1. Retournez à `http://localhost:8000/frontend/index.html`
2. L'épreuve devrait maintenant apparaître
3. Vous pouvez la télécharger

---

## 📊 Structure du projet

```
iupm-platform/
├─ frontend/
│  ├─ index.html          ← Page publique
│  ├─ admin.html          ← Dashboard admin
│  ├─ css/style.css       ← Styles
│  └─ js/main.js          ← Logique JavaScript
├─ backend/
│  ├─ api.php             ← API REST
│  ├─ config.php          ← Configuration
│  ├─ functions.php       ← Fonctions utilitaires
│  └─ uploads/            ← Fichiers uploadés
├─ database/
│  └─ iupm.sql            ← Script SQL
├─ test.php               ← Page de vérification
├─ README.md              ← Documentation complète
└─ API.md                 ← Documentation API
```

---

## 🔧 Configuration personnalisée

### Changer les identifiants admin

**Via SQL :**
```sql
USE iupm_platform;

-- Modifier le mot de passe admin
-- D'abord générez un hash :
-- En PHP: echo password_hash('nouveau_mdp', PASSWORD_BCRYPT, ['cost' => 10]);

UPDATE admins SET 
    username = 'nouvel_utilisateur',
    password = '$2y$10$...',  -- Votre hash bcrypt
    email = 'new@email.com'
WHERE id = 1;
```

### Changer la URL de l'API

Modifiez dans `frontend/js/main.js` :
```javascript
const API_URL = 'https://votre-domaine.com/backend/api.php';
```

### Augmenter la limite de taille de fichier

Modifiez dans `backend/config.php` :
```php
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100 MB
```

### Ajouter plus de types de fichiers

Modifiez dans `backend/config.php` :
```php
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'txt', 'jpg', 'png']);
```

---

## 🆘 Problèmes courants et solutions

### ❌ Erreur : "Erreur de connexion à la base de données"

**Solution :**
1. Vérifiez que MySQL est démarré
2. Vérifiez les identifiants dans `backend/config.php`
3. Vérifiez que la base de données `iupm_platform` existe

### ❌ Erreur : "Fichier non trouvé"

**Solution :**
1. Assurez-vous que `backend/uploads/` existe
2. Vérifiez les permissions : `chmod 755 backend/uploads/`
3. Le serveur doit avoir les droits d'écriture

### ❌ Erreur : "Action non trouvée"

**Solution :**
1. Vérifiez l'URL de l'API dans `frontend/js/main.js`
2. Assurez-vous que vous utilisez le bon port (8000 par défaut)

### ❌ Problème : Les identifiants ne marchent pas

**Solution :**
1. Les mots de passe sont sensibles à la casse
2. Vérifiez la base de données avec une requête SQL
3. Réinitialisez avec un nouveau hash Bcrypt

### ❌ CORS Error en production

**Solution :**
Modifiez dans `backend/config.php` :
```php
header('Access-Control-Allow-Origin: https://votre-domaine.com');
```

---

## 📚 Documentation complète

Pour plus de détails, consultez :
- **README.md** : Documentation générale
- **API.md** : Documentation complète de l'API REST

---

## 📞 Support

Pour toute question ou problème :
1. Vérifiez les logs PHP
2. Consultez la documentation
3. Vérifiez le fichier `test.php`

---

## ✅ Checklist de vérification

- [ ] PHP 7.4+ installé
- [ ] MySQL démarré
- [ ] Base de données importée
- [ ] Dossier `backend/uploads/` accessible
- [ ] Serveur lancé sur port 8000
- [ ] Page de test verte ✅
- [ ] Connexion admin réussie
- [ ] Ajout d'une épreuve réussi
- [ ] Téléchargement d'une épreuve réussi

---

**Bon développement! 🎉**

Pour toute mise à jour ou correction, consultez le README.md
