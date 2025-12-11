# GEST_ROD - Plateforme de Gestion des Épreuves Universitaires

## 📋 Vue d'ensemble

GEST_ROD est une application web complète pour la gestion des épreuves universitaires. Elle offre deux interfaces distinctes :
- **Interface Étudiants** : Accès public pour consulter et télécharger les épreuves
- **Interface Administrateur** : Tableau de bord sécurisé pour gérer les épreuves et les statistiques

## 🏗️ Architecture du projet

```
iupm-platform/
├── frontend/                    # Interface utilisateur
│   ├── index.html              # Page publique (étudiants)
│   ├── admin.html              # Dashboard administrateur
│   ├── css/
│   │   └── style.css           # Stylesheets
│   └── js/
│       └── main.js             # Logique JavaScript
├── backend/                     # Backend PHP
│   ├── config.php              # Configuration et connexion DB
│   ├── functions.php           # Fonctions utilitaires
│   ├── api.php                 # API REST
│   └── uploads/                # Dossier de stockage des fichiers
└── database/
    └── iupm.sql                # Script SQL
```

## 🚀 Installation et Configuration

### 1. Prérequis

- PHP 7.4+
- MySQL 5.7+
- Serveur web (Apache, Nginx, etc.)

### 2. Configuration de la base de données

#### Créer la base de données

```bash
mysql -u root -p < database/iupm.sql
```

Ou via phpMyAdmin :
1. Créez une nouvelle base de données nommée `iupm_platform`
2. Importez le fichier `database/iupm.sql`

#### Modifier les paramètres de connexion (optionnel)

Si nécessaire, modifiez les identifiants de la base de données dans `backend/config.php` :

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Votre mot de passe MySQL
define('DB_NAME', 'iupm_platform');
```

### 3. Configurer le serveur web

#### Avec PHP intégré (développement)

```bash
cd iupm-platform
php -S localhost:8000
```

L'application sera accessible à : `http://localhost:8000`

#### Avec Apache

1. Placez le dossier dans `htdocs` (ou le dossier de votre serveur web)
2. Configurez un VirtualHost dans Apache
3. Assurez-vous que `mod_rewrite` est activé
4. Redémarrez Apache

### 4. Permissions des fichiers

Le dossier `backend/uploads/` doit avoir les permissions d'écriture :

```bash
chmod 755 backend/uploads/
```

## 🔐 Sécurité et Authentification

### Compte administrateur par défaut

**Identifiants initiaux :**
- Nom d'utilisateur : `admin`
- Mot de passe : `admin123`

⚠️ **IMPORTANT** : Changez ces identifiants en production !

### Fonctionnalités de sécurité

- Hashage Bcrypt des mots de passe (coût 10)
- Sessions PHP sécurisées
- Validation et sanitisation des données
- Protection CSRF implicite via les tokens de session
- Upload de fichiers avec validation d'extension
- Limite de taille de fichier (50 MB par défaut)

## 📱 Interfaces

### Interface Étudiants (`index.html`)

**Fonctionnalités :**
- 👁️ Consulter toutes les épreuves disponibles
- 🔍 Filtrer par licence, filière, matière, semestre, année
- 🔎 Recherche textuelle par titre ou matière
- ⬇️ Télécharger les fichiers
- 📊 Voir les statistiques de vues/téléchargements

**Accès :** Public - Aucune authentification requise

### Interface Administrateur (`admin.html`)

**Fonctionnalités :**
- 🔒 Connexion sécurisée
- ➕ Ajouter de nouvelles épreuves avec fichier
- 📋 Voir la liste complète des épreuves
- 🗑️ Supprimer des épreuves
- 📊 Consulter les statistiques globales
- 📁 Gérer les licences, filières, matières, semestres, années

**Accès :** Sécurisé - Authentification requise

## 🛠️ Endpoints API

### Authentification

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `/api.php?action=login` | POST | Connexion admin |
| `/api.php?action=logout` | GET | Déconnexion |
| `/api.php?action=check_auth` | GET | Vérifier l'authentification |

### Épreuves

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `/api.php?action=get_epreuves` | GET | Récupérer toutes les épreuves |
| `/api.php?action=get_epreuve&id=X` | GET | Récupérer une épreuve spécifique |
| `/api.php?action=add_epreuve` | POST | Ajouter une épreuve (admin) |
| `/api.php?action=delete_epreuve` | POST | Supprimer une épreuve (admin) |
| `/api.php?action=telecharger&id=X` | GET | Télécharger un fichier |

### Données de référence

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `/api.php?action=get_licences` | GET | Récupérer les licences |
| `/api.php?action=get_filieres` | GET | Récupérer les filières |
| `/api.php?action=get_matieres` | GET | Récupérer les matières |
| `/api.php?action=get_semestres` | GET | Récupérer les semestres |
| `/api.php?action=get_annees` | GET | Récupérer les années |
| `/api.php?action=get_types_epreuves` | GET | Récupérer les types d'épreuves |

### Statistiques

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `/api.php?action=get_statistiques` | GET | Récupérer les statistiques (admin) |

## 📊 Structure de la base de données

### Tables principales

#### `admins`
- Stocke les comptes administrateurs
- Mots de passe hashés en Bcrypt

#### `licences`
- Définit les licences académiques

#### `filieres`
- Filières au sein de chaque licence

#### `matieres`
- Matières au sein de chaque filière

#### `semestres`
- Périodes d'enseignement

#### `annees`
- Années académiques

#### `types_epreuves`
- Types d'épreuves (Examen, Contrôle, TD, etc.)

#### `epreuves`
- Épreuves avec toutes les métadonnées
- Compteurs de vues et téléchargements

#### `statistiques_telechargements`
- Trace des téléchargements avec IP et user-agent

## 🎨 Design et Responsivité

- Design moderne avec gradient violet/rose
- Entièrement responsive (mobile, tablette, desktop)
- Interface intuitive avec cartes (cards) et tableaux
- Thème clair et cohérent
- Animations fluides et transitions

## 📝 Formats de fichier autorisés

Par défaut, les formats suivants sont acceptés :
- `pdf`, `doc`, `docx`, `xls`, `xlsx`, `ppt`, `pptx`, `zip`, `rar`, `txt`

Pour modifier, éditez dans `backend/config.php` :

```php
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', ...]);
```

## 💾 Limite de taille des fichiers

Par défaut : **50 MB**

Pour modifier, éditez dans `backend/config.php` :

```php
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50 MB
```

## 🔧 Configuration avancée

### URL de base de l'API

Modifiez dans `frontend/js/main.js` :

```javascript
const API_URL = 'http://localhost:8000/backend/api.php';
```

### Durée de session

Modifiez dans `backend/config.php` :

```php
define('SESSION_LIFETIME', 3600 * 24); // 24 heures
```

## 📈 Fonctionnalités futures

- ✅ Gestion multi-admins avec rôles
- ✅ Statistiques graphiques avancées
- ✅ Limitation de téléchargement par étudiant
- ✅ Système d'avis/notes pour les épreuves
- ✅ Export des statistiques (PDF, Excel)
- ✅ Intégration LDAP/SSO
- ✅ Notification par email

## 🐛 Dépannage

### Erreur de connexion à la base de données

Vérifiez que :
1. MySQL est démarré
2. Les identifiants dans `config.php` sont corrects
3. La base de données `iupm_platform` existe

### Erreur lors de l'upload de fichier

Vérifiez que :
1. Le dossier `backend/uploads/` existe et est accessible en écriture
2. La taille du fichier ne dépasse pas la limite
3. L'extension est autorisée

### Problème de CORS en production

Modifiez les en-têtes CORS dans `backend/config.php` selon votre domaine :

```php
header('Access-Control-Allow-Origin: https://votre-domaine.com');
```

## 📄 Licence

Ce projet est fourni à titre d'exemple éducatif.

## 👨‍💻 Support

Pour toute question ou problème, consultez la documentation ou contactez l'administrateur système.

---

**Dernière mise à jour :** Décembre 2025
