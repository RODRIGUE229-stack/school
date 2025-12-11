# IUPM Platform - Documentation API REST

## Vue d'ensemble

L'API REST de IUPM Platform est accessible via `backend/api.php` et fonctionne avec les requêtes HTTP standard (GET, POST). Les réponses sont toujours en format JSON.

## Format des requêtes

### URL de base
```
http://localhost:8000/backend/api.php
```

### Structure générale
```
GET  /api.php?action=ACTION_NAME
POST /api.php?action=ACTION_NAME
```

### Exemple avec fetch (JavaScript)
```javascript
// GET
fetch('http://localhost:8000/backend/api.php?action=get_epreuves')
    .then(r => r.json())
    .then(data => console.log(data));

// POST avec données
fetch('http://localhost:8000/backend/api.php?action=login', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({username: 'admin', password: 'admin123'})
})
    .then(r => r.json())
    .then(data => console.log(data));
```

---

## Endpoints

### 🔐 AUTHENTIFICATION

#### 1. Login
```
POST /api.php?action=login
```

**Corps de la requête :**
```json
{
    "username": "admin",
    "password": "admin123"
}
```

**Réponse (succès) :**
```json
{
    "success": true,
    "message": "Connexion réussie",
    "admin": {
        "id": 1,
        "username": "admin",
        "email": "admin@iupm.com"
    }
}
```

**Réponse (erreur) :**
```json
{
    "success": false,
    "message": "Identifiants invalides"
}
```

---

#### 2. Logout
```
GET /api.php?action=logout
```

**Réponse :**
```json
{
    "success": true,
    "message": "Déconnexion réussie"
}
```

---

#### 3. Vérifier l'authentification
```
GET /api.php?action=check_auth
```

**Réponse (connecté) :**
```json
{
    "success": true,
    "authenticated": true,
    "admin": {
        "id": 1,
        "username": "admin",
        "email": "admin@iupm.com"
    }
}
```

**Réponse (non connecté) :**
```json
{
    "success": true,
    "authenticated": false
}
```

---

### 📚 GESTION DES ÉPREUVES

#### 1. Récupérer toutes les épreuves
```
GET /api.php?action=get_epreuves
```

**Paramètres (optionnels) :**
- `licence_id`: ID de la licence
- `filiere_id`: ID de la filière
- `matiere_id`: ID de la matière
- `semestre_id`: ID du semestre
- `annee_id`: ID de l'année

**Exemple :**
```
GET /api.php?action=get_epreuves&licence_id=1&annee_id=2024
```

**Réponse :**
```json
{
    "success": true,
    "epreuves": [
        {
            "id": 1,
            "titre": "Examen Final - Algorithmique",
            "type_fichier": "pdf",
            "chemin_fichier": "uploads/epreuve_xxx.pdf",
            "nombre_vues": 45,
            "nombre_telecharges": 23,
            "taille_fichier": 2097152,
            "created_at": "2025-12-10 14:30:00",
            "matiere": "Algorithmique",
            "type_epreuve": "Examen",
            "filiere": "Informatique Générale",
            "licence": "Licence Informatique",
            "semestre": 1,
            "annee": 2024
        }
    ]
}
```

---

#### 2. Récupérer une épreuve spécifique
```
GET /api.php?action=get_epreuve&id=1
```

**Réponse :** (identique à get_epreuves mais pour une seule épreuve)

**Effet :** Incrémente le compteur de vues

---

#### 3. Ajouter une épreuve
```
POST /api.php?action=add_epreuve
```

**Authentification requise :** OUI

**Corps de la requête :**
```json
{
    "titre": "Examen Final - Algorithmique",
    "matiere_id": 1,
    "type_id": 1,
    "semester_id": 1,
    "annee_id": 1,
    "chemin_fichier": "uploads/epreuve_xxx.pdf",
    "type_fichier": "pdf",
    "taille_fichier": 2097152
}
```

**Réponse (succès) :**
```json
{
    "success": true,
    "message": "Épreuve ajoutée avec succès",
    "id": 42
}
```

**Réponse (erreur) :**
```json
{
    "success": false,
    "message": "Données incomplètes"
}
```

---

#### 4. Supprimer une épreuve
```
POST /api.php?action=delete_epreuve
```

**Authentification requise :** OUI

**Corps de la requête :**
```json
{
    "id": 42
}
```

**Réponse :**
```json
{
    "success": true,
    "message": "Épreuve supprimée"
}
```

---

#### 5. Télécharger une épreuve
```
GET /api.php?action=telecharger&id=1
```

**Effet :**
- Incrémente le compteur de téléchargements
- Enregistre les statistiques (IP, User-Agent)
- Retourne le fichier en tant que fichier à télécharger

**Réponse :** Fichier binaire (pas du JSON)

---

### 📤 UPLOAD DE FICHIER

#### Upload de fichier
```
POST /api.php?action=upload
```

**Authentification requise :** OUI

**Contenu :**
- Utiliser `FormData` avec clé `file`

**Exemple (JavaScript) :**
```javascript
const formData = new FormData();
formData.append('file', fileInputElement.files[0]);

fetch('http://localhost:8000/backend/api.php?action=upload', {
    method: 'POST',
    body: formData
})
.then(r => r.json())
.then(data => console.log(data));
```

**Réponse (succès) :**
```json
{
    "success": true,
    "message": "Fichier uploadé",
    "filename": "epreuve_xyz123.pdf",
    "filepath": "/path/to/uploads/epreuve_xyz123.pdf",
    "url": "http://localhost:8000/backend/uploads/epreuve_xyz123.pdf",
    "size": 2097152,
    "extension": "pdf"
}
```

**Réponse (erreur) :**
```json
{
    "success": false,
    "message": "Fichier trop volumineux"
}
```

---

### 📋 DONNÉES DE RÉFÉRENCE

#### 1. Récupérer les licences
```
GET /api.php?action=get_licences
```

**Réponse :**
```json
{
    "success": true,
    "licences": [
        {
            "id": 1,
            "nom": "Licence Informatique",
            "description": "Licence en Informatique et Systèmes",
            "created_at": "2025-12-10 10:00:00"
        }
    ]
}
```

---

#### 2. Récupérer les filières
```
GET /api.php?action=get_filieres?filiere_id=1
```

**Paramètres :**
- `filiere_id` (optionnel): ID de la licence

**Réponse :**
```json
{
    "success": true,
    "filieres": [
        {
            "id": 1,
            "nom": "Informatique Générale",
            "licence_id": 1,
            "description": "Formation générale en informatique",
            "created_at": "2025-12-10 10:00:00"
        }
    ]
}
```

---

#### 3. Récupérer les matières
```
GET /api.php?action=get_matieres?filiere_id=1
```

**Paramètres :**
- `filiere_id` (optionnel): ID de la filière

**Réponse :**
```json
{
    "success": true,
    "matieres": [
        {
            "id": 1,
            "nom": "Algorithmique",
            "code_matiere": "ALG101",
            "filiere_id": 1,
            "description": "Fondamentaux de l'algorithmique",
            "created_at": "2025-12-10 10:00:00"
        }
    ]
}
```

---

#### 4. Récupérer les semestres
```
GET /api.php?action=get_semestres
```

**Réponse :**
```json
{
    "success": true,
    "semestres": [
        {
            "id": 1,
            "numero": 1,
            "nom": "Semestre 1",
            "created_at": "2025-12-10 10:00:00"
        }
    ]
}
```

---

#### 5. Récupérer les années
```
GET /api.php?action=get_annees
```

**Réponse :**
```json
{
    "success": true,
    "annees": [
        {
            "id": 1,
            "annee": 2024,
            "description": "Année académique 2024-2025",
            "created_at": "2025-12-10 10:00:00"
        }
    ]
}
```

---

#### 6. Récupérer les types d'épreuves
```
GET /api.php?action=get_types_epreuves
```

**Réponse :**
```json
{
    "success": true,
    "types": [
        {
            "id": 1,
            "nom": "Examen",
            "description": "Examen final"
        }
    ]
}
```

---

### 📊 STATISTIQUES

#### Récupérer les statistiques globales
```
GET /api.php?action=get_statistiques
```

**Authentification requise :** OUI

**Réponse :**
```json
{
    "success": true,
    "stats": {
        "total_epreuves": 42,
        "total_vues": 1250,
        "total_telecharges": 856,
        "top_epreuves": [
            {
                "id": 1,
                "titre": "Examen Final - Algorithmique",
                "nombre_vues": 120,
                "nombre_telecharges": 98
            }
        ],
        "epreuves_par_annee": [
            {
                "annee": 2024,
                "total": 25
            }
        ]
    }
}
```

---

## Codes de statut HTTP

| Code | Signification |
|------|---------------|
| 200 | OK - Requête réussie |
| 400 | Bad Request - Données invalides |
| 401 | Unauthorized - Authentification requise |
| 404 | Not Found - Ressource non trouvée |
| 500 | Internal Server Error - Erreur serveur |

---

## Gestion des erreurs

Toutes les réponses d'erreur suivent ce format :

```json
{
    "success": false,
    "message": "Description de l'erreur"
}
```

### Exemples courants

**Authentification manquante :**
```json
{
    "success": false,
    "message": "Non autorisé"
}
```

**Action inexistante :**
```json
{
    "success": false,
    "message": "Action non trouvée"
}
```

**Données manquantes :**
```json
{
    "success": false,
    "message": "Données incomplètes"
}
```

---

## Sessions et Authentification

### Fonctionnement

1. L'utilisateur se connecte avec `action=login`
2. La session est créée côté serveur
3. Les cookies de session sont envoyés au client
4. Les requêtes ultérieures incluent automatiquement les cookies
5. Le serveur valide la session pour les actions sécurisées

### Sécurité

- Les sessions expirent après 24 heures (configurable)
- Les mots de passe sont hashés en Bcrypt (coût 10)
- Les identifiants invalides ne révèlent pas si l'utilisateur existe
- Les données sont validées et échappées avant utilisation

---

## Exemples d'intégration

### Exemple 1 : Connexion et récupération des épreuves

```javascript
// 1. Se connecter
const loginRes = await fetch('http://localhost:8000/backend/api.php?action=login', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({username: 'admin', password: 'admin123'})
});

const loginData = await loginRes.json();

if (loginData.success) {
    console.log('Connecté en tant que:', loginData.admin.username);
    
    // 2. Récupérer les épreuves
    const epreuvesRes = await fetch('http://localhost:8000/backend/api.php?action=get_epreuves');
    const epreuvesData = await epreuvesRes.json();
    
    console.log('Nombre d\'épreuves:', epreuvesData.epreuves.length);
}
```

### Exemple 2 : Ajouter une épreuve avec upload

```javascript
// 1. Uploader le fichier
const uploadForm = new FormData();
uploadForm.append('file', document.getElementById('fileInput').files[0]);

const uploadRes = await fetch('http://localhost:8000/backend/api.php?action=upload', {
    method: 'POST',
    body: uploadForm
});

const uploadData = await uploadRes.json();

if (uploadData.success) {
    // 2. Ajouter l'épreuve à la BD
    const epreuveRes = await fetch('http://localhost:8000/backend/api.php?action=add_epreuve', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            titre: 'Mon épreuve',
            matiere_id: 1,
            type_id: 1,
            semester_id: 1,
            annee_id: 1,
            chemin_fichier: uploadData.filepath,
            type_fichier: uploadData.extension,
            taille_fichier: uploadData.size
        })
    });
    
    const epreuveData = await epreuveRes.json();
    console.log('Épreuve créée avec ID:', epreuveData.id);
}
```

---

## Limites et restrictions

| Aspect | Limite |
|--------|--------|
| Taille max de fichier | 50 MB |
| Durée de session | 24 heures |
| Formats autorisés | PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, RAR, TXT |
| Requêtes simultanées | Sans limite |

---

## Support et troubleshooting

### Erreur CORS

Si vous obtenez une erreur CORS, c'est que votre frontend n'est pas sur le même domaine/port que le backend.

**Solution :**
- Développement : Utilisez le même serveur PHP
- Production : Configurez les en-têtes CORS dans `config.php`

### Session perdue

Si la session expire :
- Reconnectez-vous avec `action=login`
- Vérifiez que les cookies sont activés dans le navigateur

### Fichier non trouvé après upload

Le fichier a peut-être été supprimé :
- Vérifiez que `backend/uploads/` existe et est accessible
- Vérifiez les permissions du dossier (755)

---

**Dernière mise à jour :** Décembre 2025
