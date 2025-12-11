#!/bin/bash

# ================================================
# IUPM Platform - Installation Script
# ================================================

echo "🚀 Installation de IUPM Platform..."
echo ""

# Vérifier PHP
if ! command -v php &> /dev/null; then
    echo "❌ PHP n'est pas installé"
    exit 1
fi

echo "✅ PHP détecté: $(php -v | head -n 1)"
echo ""

# Créer les répertoires
echo "📁 Création des répertoires..."
mkdir -p backend/uploads
mkdir -p database
mkdir -p frontend/css
mkdir -p frontend/js
echo "✅ Répertoires créés"
echo ""

# Permissions
echo "🔒 Configuration des permissions..."
chmod 755 backend/uploads
chmod 644 backend/*.php
chmod 644 frontend/*.html
chmod 644 frontend/css/*.css
chmod 644 frontend/js/*.js
echo "✅ Permissions configurées"
echo ""

# Base de données
echo "💾 Veuillez importer la base de données:"
echo ""
echo "   Avec MySQL en ligne de commande:"
echo "   mysql -u root -p < database/iupm.sql"
echo ""
echo "   Ou via phpMyAdmin:"
echo "   1. Créez une base de données 'iupm_platform'"
echo "   2. Importez 'database/iupm.sql'"
echo ""

# Configuration
echo "⚙️  Configuration:"
echo ""
echo "   1. Vérifiez/modifiez 'backend/config.php' si nécessaire"
echo "   2. Changez les identifiants admin par défaut"
echo "   3. Configurez votre serveur web"
echo ""

# Serveur de développement
echo "🌐 Démarrer le serveur de développement:"
echo ""
echo "   php -S localhost:8000"
echo ""
echo "   Puis accédez à: http://localhost:8000"
echo ""

echo "✅ Installation terminée!"
