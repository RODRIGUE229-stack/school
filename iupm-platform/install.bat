@echo off
REM ================================================
REM IUPM Platform - Installation Script (Windows)
REM ================================================

echo.
echo 🚀 Installation de IUPM Platform
echo.

REM Vérifier PHP
php -v >nul 2>&1
if errorlevel 1 (
    echo ❌ PHP n'est pas installe ou n'est pas dans le PATH
    pause
    exit /b 1
)

for /f "tokens=2" %%i in ('php -v ^| findstr /R "PHP"') do set PHP_VERSION=%%i
echo ✅ PHP detecte: %PHP_VERSION%
echo.

REM Créer les répertoires
echo 📁 Creation des repertoires...
if not exist "backend\uploads" mkdir "backend\uploads"
if not exist "database" mkdir "database"
if not exist "frontend\css" mkdir "frontend\css"
if not exist "frontend\js" mkdir "frontend\js"
echo ✅ Repertoires crees
echo.

REM Base de données
echo 💾 Veuillez importer la base de donnees:
echo.
echo    Avec MySQL en ligne de commande:
echo    mysql -u root -p ^< database\iupm.sql
echo.
echo    Ou via phpMyAdmin:
echo    1. Creez une base de donnees 'iupm_platform'
echo    2. Importez 'database\iupm.sql'
echo.

REM Configuration
echo ⚙️  Configuration:
echo.
echo    1. Verifiez/modifiez 'backend\config.php' si necessaire
echo    2. Changez les identifiants admin par defaut
echo    3. Configurez votre serveur web
echo.

REM Serveur de développement
echo 🌐 Demarrer le serveur de developpement:
echo.
echo    php -S localhost:8000
echo.
echo    Puis accedez a: http://localhost:8000
echo.

echo ✅ Installation terminez!
echo.
pause
