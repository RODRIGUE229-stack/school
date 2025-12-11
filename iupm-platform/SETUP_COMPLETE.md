# IUPM Platform - Guide de Finalisation

## ✓ État de la Configuration

### 1. Base de Données MySQL
- ✓ Base de données `iupm_platform` créée
- ✓ Schéma complet importé (8 tables)
- ✓ Données de test importées
- ✓ Mots de passe sécurisés configurés

### 2. Comptes Admins Disponibles
```
1. Admin Principal
   Username: admin
   Password: AdminSecure2024!
   Email: admin@iupm.com

2. Coordinateur
   Username: coordinateur
   Password: Coord2024Secure@
   Email: coord@iupm.com

3. Gestionnaire
   Username: gestionnaire
   Password: Gestion2024@Secure
   Email: gestionnaire@iupm.com
```

### 3. Structure de la Base de Données
- **admins**: 3 administrateurs
- **licences**: 8 licences académiques
- **filieres**: 12 filières
- **matieres**: 18 matières
- **epreuves**: 8 épreuves de test
- **semestres**: 6 semestres
- **annees**: 3 années académiques
- **types_epreuves**: 6 types d'épreuves

## 🚀 Démarrage du Projet

### Option 1: Avec XAMPP (Recommandé)

#### Étape 1: Démarrer Apache et MySQL
1. Ouvrir XAMPP Control Panel
2. Cliquer sur "Start" pour Apache
3. Cliquer sur "Start" pour MySQL

#### Étape 2: Accéder au projet
```
Frontend: http://localhost:8000/school/iupm-platform/frontend/
Admin:    http://localhost:8000/school/iupm-platform/frontend/admin.html
```

#### Étape 3: Se connecter
- Utiliser les credentials ci-dessus
- Le mot de passe est requis pour accéder au panneau administrateur

### Option 2: Avec PHP Server intégré
```bash
cd C:\xampp\htdocs\school\iupm-platform
php -S localhost:8000
```

## 📋 API Endpoints

### Authentification
```
POST /backend/api.php?action=login
- Paramètres: { username, password }
- Réponse: { success, message, admin }

GET /backend/api.php?action=check_auth
- Vérifie l'authentification actuelle

GET /backend/api.php?action=logout
- Déconnexion
```

### Épreuves
```
GET /backend/api.php?action=get_epreuves
- Récupère toutes les épreuves

GET /backend/api.php?action=get_epreuve&id=ID
- Récupère une épreuve spécifique

POST /backend/api.php?action=upload_epreuve
- Upload une nouvelle épreuve (admin)

DELETE /backend/api.php?action=delete_epreuve&id=ID
- Supprime une épreuve (admin)
```

### Licences, Filières, Matières
```
GET /backend/api.php?action=get_licences
- Récupère toutes les licences

GET /backend/api.php?action=get_filieres&licence_id=ID
- Récupère les filières d'une licence

GET /backend/api.php?action=get_matieres&filiere_id=ID
- Récupère les matières d'une filière
```

## 🔒 Sécurité

### Mots de passe
- Tous les mots de passe sont hachés avec bcrypt (cost: 10)
- Les passwords sont sauvegardés de manière sécurisée en base de données

### Base de Données
- Connexion PDO avec paramètres préparés (prévention SQL injection)
- Charset UTF-8 configuré
- Sessions PHP sécurisées

### Fichiers Upload
- Répertoire dédié: `backend/uploads/`
- Extensions autorisées: pdf, doc, docx, xls, xlsx, ppt, pptx, zip, rar, txt
- Limite de fichier: 50 MB

## 📁 Structure du Projet

```
iupm-platform/
├── frontend/
│   ├── index.html          (Accueil utilisateur)
│   ├── admin.html          (Panneau administrateur)
│   ├── css/
│   │   └── style.css       (Styles)
│   └── js/
│       └── main.js         (JavaScript frontend)
├── backend/
│   ├── api.php             (API REST)
│   ├── config.php          (Configuration DB)
│   ├── functions.php       (Fonctions utilitaires)
│   └── uploads/            (Répertoire des fichiers)
├── database/
│   ├── iupm.sql            (Schéma principal)
│   └── test_data.sql       (Données de test)
├── setup_passwords.php     (Configuration mots de passe)
├── test_setup.php          (Tests de configuration)
└── README.md               (Documentation)
```

## 🧪 Tests

### Vérifier la configuration
```bash
php test_setup.php
```

### Tester les APIs
Utiliser `test-api.ps1` (Windows) ou `test-api.sh` (Linux/Mac)

## ⚙️ Configuration Avancée

### Modifier la connexion DB
Éditer `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'iupm_platform');
define('DB_PORT', 3306);
```

### Ajouter un nouvel admin
```sql
INSERT INTO admins (username, password, email) VALUES 
('newadmin', '$2y$10$...', 'email@example.com');
```
Note: Générer le hash avec:
```php
password_hash('motdepasse', PASSWORD_BCRYPT, ['cost' => 10])
```

## 📝 Notes Importantes

1. **Sauvegardes**: Sauvegardez régulièrement la base de données
2. **Permissions**: Assurez-vous que le répertoire `uploads/` est accessible en écriture
3. **Sessions**: Les sessions PHP expirent après 24 heures (configurable)
4. **Développement**: Activer `PDO::ERRMODE_EXCEPTION` pour déboguer les erreurs

## 🆘 Dépannage

### Erreur: "Connexion à la base de données échouée"
- Vérifier que MySQL est démarré
- Vérifier les credentials en `backend/config.php`
- Vérifier que la base de données `iupm_platform` existe

### Erreur: "404 Not Found"
- Vérifier le port du serveur web
- Vérifier les chemins des fichiers
- Vérifier les permissions du répertoire

### Erreur: "Upload échoué"
- Vérifier les permissions du répertoire `backend/uploads/`
- Vérifier le limite de fichier (50MB)
- Vérifier l'extension du fichier

## 📞 Support

Pour plus d'informations, consultez:
- [QUICKSTART.md](QUICKSTART.md)
- [API.md](API.md)
- [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)
