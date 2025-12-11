#!/bin/bash

# ================================================
# IUPM Platform - Exemples de requêtes cURL
# ================================================

# Base URL de l'API
API="http://localhost:8000/backend/api.php"

echo "🧪 IUPM Platform - Test API avec cURL"
echo "======================================"
echo ""

# ================================================
# 1. LOGIN
# ================================================

echo "1️⃣  Connexion admin..."
curl -X POST "${API}?action=login" \
  -H "Content-Type: application/json" \
  -d '{
    "username": "admin",
    "password": "admin123"
  }' \
  -b cookies.txt -c cookies.txt \
  -s -o /dev/null -w "Status: %{http_code}\n"

echo ""

# ================================================
# 2. VÉRIFIER AUTHENTIFICATION
# ================================================

echo "2️⃣  Vérifier l'authentification..."
curl -X GET "${API}?action=check_auth" \
  -b cookies.txt \
  -s | python -m json.tool

echo ""

# ================================================
# 3. GET LICENCES
# ================================================

echo "3️⃣  Récupérer les licences..."
curl -X GET "${API}?action=get_licences" \
  -s | python -m json.tool | head -30

echo ""

# ================================================
# 4. GET FILIÈRES
# ================================================

echo "4️⃣  Récupérer les filières..."
curl -X GET "${API}?action=get_filieres" \
  -s | python -m json.tool | head -30

echo ""

# ================================================
# 5. GET MATIERES
# ================================================

echo "5️⃣  Récupérer les matières..."
curl -X GET "${API}?action=get_matieres" \
  -s | python -m json.tool | head -30

echo ""

# ================================================
# 6. GET SEMESTRES
# ================================================

echo "6️⃣  Récupérer les semestres..."
curl -X GET "${API}?action=get_semestres" \
  -s | python -m json.tool

echo ""

# ================================================
# 7. GET ANNEES
# ================================================

echo "7️⃣  Récupérer les années..."
curl -X GET "${API}?action=get_annees" \
  -s | python -m json.tool

echo ""

# ================================================
# 8. GET TYPES ÉPREUVES
# ================================================

echo "8️⃣  Récupérer les types d'épreuves..."
curl -X GET "${API}?action=get_types_epreuves" \
  -s | python -m json.tool

echo ""

# ================================================
# 9. GET TOUTES LES ÉPREUVES
# ================================================

echo "9️⃣  Récupérer toutes les épreuves..."
curl -X GET "${API}?action=get_epreuves" \
  -s | python -m json.tool | head -50

echo ""

# ================================================
# 10. GET STATISTIQUES (authentifié)
# ================================================

echo "🔟 Récupérer les statistiques..."
curl -X GET "${API}?action=get_statistiques" \
  -b cookies.txt \
  -s | python -m json.tool

echo ""

# ================================================
# 11. UPLOAD DE FICHIER
# ================================================

echo "1️⃣1️⃣  Upload de fichier..."
echo "Note: Créez d'abord un fichier test.pdf ou utilisez un PDF existant"

if [ -f "test.pdf" ]; then
    curl -X POST "${API}?action=upload" \
      -H "Content-Type: multipart/form-data" \
      -F "file=@test.pdf" \
      -b cookies.txt \
      -s | python -m json.tool
else
    echo "❌ Fichier test.pdf non trouvé"
fi

echo ""

# ================================================
# 12. AJOUTER UNE ÉPREUVE
# ================================================

echo "1️⃣2️⃣  Ajouter une épreuve..."
curl -X POST "${API}?action=add_epreuve" \
  -H "Content-Type: application/json" \
  -d '{
    "titre": "Examen Test API",
    "matiere_id": 1,
    "type_id": 1,
    "semester_id": 1,
    "annee_id": 1,
    "chemin_fichier": "uploads/test.pdf",
    "type_fichier": "pdf",
    "taille_fichier": 1024000
  }' \
  -b cookies.txt \
  -s | python -m json.tool

echo ""

# ================================================
# 13. LOGOUT
# ================================================

echo "1️⃣3️⃣  Déconnexion..."
curl -X GET "${API}?action=logout" \
  -b cookies.txt \
  -s | python -m json.tool

echo ""
echo "✅ Tests terminés!"
echo ""
echo "Note: Les cookies sont stockés dans 'cookies.txt'"
echo "Vous pouvez les réutiliser pour d'autres requêtes"
