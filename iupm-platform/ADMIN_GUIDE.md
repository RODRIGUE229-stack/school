# 🎓 IUPM Platform - Guide Admin (Site Vierge)

## 📋 État du Projet

**Site complètement vierge:**
- ✅ 0 Licences
- ✅ 0 Filières
- ✅ 0 Matières
- ✅ 0 Épreuves
- ✅ 0 Années
- ✅ 6 Types d'épreuves (Examen, Contrôle Continu, TD, TP, Partiel, Correction)
- ✅ 3 Semestres de base (Semestre 1, 2, 3)

---

## 🔐 Mots de Passe Administrateur

### Admin Principal
```
Username: admin
Password: AdminSecure2024!
Email: admin@iupm.com
```

### Autres Comptes
```
Username: coordinateur
Password: Coord2024Secure@
Email: coord@iupm.com

Username: gestionnaire
Password: Gestion2024@Secure
Email: gestionnaire@iupm.com
```

---

## 🚀 Démarrage Rapide

### 1. Accéder à l'Admin Panel
```
http://localhost/school/iupm-platform/frontend/admin.html
```

### 2. Se Connecter
```
Username: admin
Password: AdminSecure2024!
```

### 3. Ajouter les Données Progressivement

L'interface est vierge au démarrage. L'admin doit créer:

#### Étape 1: Créer les Licences
- Aller à l'onglet "Ajouter Licence" ou via le formulaire
- Exemple:
  - Nom: `Licence Informatique`
  - Description: `Licence en Informatique et Systèmes`

#### Étape 2: Créer les Filières (par Licence)
- Sélectionner une licence
- Ajouter des filières:
  - Exemple: `Développement Web` pour `Licence Informatique`

#### Étape 3: Créer les Matières (par Filière)
- Sélectionner une filière
- Ajouter des matières:
  - Exemple: `HTML/CSS Avancé` (code: WEB201) pour `Développement Web`

#### Étape 4: Créer les Années Académiques
- Ajouter des années:
  - Exemple: `2025` (Année académique 2025-2026)

#### Étape 5: Ajouter les Épreuves
- Le formulaire de sélection sera auto-complété avec vos créations:
  - Sélectionner Licence → Filière → Matière
  - Sélectionner Type d'épreuve (6 options disponibles)
  - Sélectionner Semestre (3 options: 1, 2, 3)
  - Sélectionner Année
  - Ajouter titre et fichier
- L'épreuve s'affichera automatiquement dans la liste

---

## 📝 Structure Hiérarchique

```
Licence (ex: Licence Informatique)
  ├─ Filière 1 (ex: Développement Web)
  │   ├─ Matière 1 (ex: HTML/CSS)
  │   │   └─ Épreuve 1 (ex: Examen Final - HTML/CSS)
  │   └─ Matière 2 (ex: JavaScript)
  │       └─ Épreuve 2 (ex: Partiel - JavaScript)
  └─ Filière 2 (ex: Cybersécurité)
      ├─ Matière 3
      └─ Matière 4

Années: 2025, 2026, etc.
Semestres: 1, 2, 3
Types d'épreuves: Examen, CC, TD, TP, Partiel, Correction
```

---

## 🎯 API Endpoints pour Admin

### Ajouter une Licence
```bash
POST /backend/api.php?action=add_licence
Content-Type: application/json

{
  "nom": "Licence Informatique",
  "description": "Licence en Informatique"
}
```

### Ajouter une Filière
```bash
POST /backend/api.php?action=add_filiere
Content-Type: application/json

{
  "nom": "Développement Web",
  "licence_id": 1,
  "description": "Spécialisation en dev web"
}
```

### Ajouter une Matière
```bash
POST /backend/api.php?action=add_matiere
Content-Type: application/json

{
  "nom": "HTML/CSS Avancé",
  "code_matiere": "WEB201",
  "filiere_id": 1,
  "description": "Développement web avancé"
}
```

### Ajouter une Année
```bash
POST /backend/api.php?action=add_annee
Content-Type: application/json

{
  "annee": 2025,
  "description": "Année académique 2025-2026"
}
```

### Ajouter une Épreuve
```bash
POST /backend/api.php?action=add_epreuve
Content-Type: application/json

{
  "titre": "Examen Final - HTML/CSS",
  "matiere_id": 1,
  "type_id": 1,
  "semester_id": 1,
  "annee_id": 1,
  "chemin_fichier": "uploads/exam_html.pdf",
  "type_fichier": "pdf",
  "taille_fichier": 2097152
}
```

### Uploader un Fichier
```bash
POST /backend/api.php?action=upload
Content-Type: multipart/form-data

file: <fichier binaire>
```

---

## 🔄 Filtrage Automatique

Une fois que vous avez ajouté une épreuve:
1. Elle apparaît automatiquement dans la liste
2. Les filtres se mettent à jour automatiquement (années, licences, etc.)
3. L'épreuve peut être consultée, téléchargée, et supprimée

---

## 📤 Upload de Fichiers

### Formats Autorisés
- PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, RAR, TXT

### Taille Maximale
- 50 MB par fichier

### Stockage
- Fichiers sauvegardés dans: `backend/uploads/`
- Accès URL: `http://localhost/school/iupm-platform/backend/uploads/`

---

## 🧪 Test Automatique

Pour tester l'ajout automatique de données:
```bash
cd C:\xampp\htdocs\school\iupm-platform
php test_add_data.php
```

Cela ajoutera automatiquement:
- 1 Licence
- 1 Filière
- 1 Matière
- 1 Année

---

## 📊 Statistiques Admin

Depuis le dashboard, vous pouvez voir:
- Nombre total d'épreuves
- Nombre total de vues
- Nombre total de téléchargements
- Top 5 épreuves les plus téléchargées

---

## ✅ Checklist de Démarrage

- [ ] Se connecter avec admin / AdminSecure2024!
- [ ] Créer au moins 1 Licence
- [ ] Créer au moins 1 Filière pour la Licence
- [ ] Créer au moins 1 Matière pour la Filière
- [ ] Créer au moins 1 Année
- [ ] Ajouter au moins 1 Épreuve (avec fichier)
- [ ] Vérifier l'affichage dans la liste
- [ ] Tester le téléchargement

---

## 🆘 Dépannage

### Le dropdown de filière est vide
- Vérifier que vous avez créé une Licence
- Sélectionner la Licence d'abord

### Le dropdown de matière est vide
- Vérifier que vous avez créé une Filière
- Sélectionner la Filière d'abord

### L'épreuve n'apparaît pas après ajout
- Recharger la page (F5)
- Vérifier les filtres appliqués
- Vérifier dans la console du navigateur (F12) pour les erreurs

### Erreur "Non autorisé" lors de l'ajout
- Vérifier que vous êtes connecté
- Vérifier que la session n'a pas expiré (24h)
- Se reconnecter

---

## 📞 Support

Tous les endpoints sont disponibles sous:
```
http://localhost/school/iupm-platform/backend/api.php?action=<action>
```

Consultez [API.md](API.md) pour la documentation complète.

---

**Bienvenue sur IUPM Platform! 🚀**
