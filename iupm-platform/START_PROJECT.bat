@echo off
REM ================================================
REM IUPM Platform - Script de démarrage XAMPP
REM ================================================

cls
echo.
echo ╔════════════════════════════════════════════╗
echo ║    IUPM Platform - Démarrage du Projet    ║
echo ╚════════════════════════════════════════════╝
echo.

REM Chemins
set XAMPP_PATH=C:\xampp
set PROJECT_PATH=%XAMPP_PATH%\htdocs\school\iupm-platform
set PHP_PATH=%XAMPP_PATH%\php\php.exe

echo [1] Vérification de XAMPP...
if not exist "%XAMPP_PATH%" (
    echo ✗ XAMPP non trouvé à %XAMPP_PATH%
    echo   Veuillez installer XAMPP ou ajuster le chemin.
    pause
    exit /b 1
)
echo ✓ XAMPP trouvé

echo.
echo [2] Vérification de la base de données...
"%XAMPP_PATH%\mysql\bin\mysql" -u root -e "SELECT VERSION();" >nul 2>&1
if errorlevel 1 (
    echo ✗ MySQL n'est pas démarré
    echo   Démarrage de MySQL...
    cd /d "%XAMPP_PATH%"
    call mysql_start.bat
) else (
    echo ✓ MySQL est opérationnel
)

echo.
echo [3] Vérification de la base de données iupm_platform...
"%XAMPP_PATH%\mysql\bin\mysql" -u root iupm_platform -e "SELECT COUNT(*) as admins FROM admins;" >nul 2>&1
if errorlevel 1 (
    echo ✗ Base de données non trouvée
    echo   Importation du schéma...
    powershell -Command "cd '%PROJECT_PATH%'; $content = Get-Content 'database\iupm.sql' -Raw; $content | & '%XAMPP_PATH%\mysql\bin\mysql' -u root"
    echo ✓ Schéma importé
) else (
    echo ✓ Base de données trouvée
)

echo.
echo [4] Démarrage du serveur web...
cd /d "%PROJECT_PATH%"

REM Déterminer si Apache est déjà en cours d'exécution
tasklist | find /i "Apache" >nul 2>&1
if errorlevel 1 (
    echo   Démarrage d'Apache...
    cd /d "%XAMPP_PATH%"
    call apache_start.bat
    timeout /t 3 >nul
) else (
    echo ✓ Apache est déjà en cours d'exécution
)

echo.
echo ✓ Configuration complète!
echo.
echo ════════════════════════════════════════════
echo.
echo 📱 Accès au projet:
echo.
echo Frontend: http://localhost:8000/school/iupm-platform/frontend/
echo Admin:    http://localhost:8000/school/iupm-platform/frontend/admin.html
echo.
echo ════════════════════════════════════════════
echo.
echo 🔐 Credentials:
echo   Username: admin
echo   Password: AdminSecure2024!
echo.
echo (Autres admins disponibles: coordinateur, gestionnaire)
echo.
echo ════════════════════════════════════════════
echo.
echo Appuyez sur une touche pour continuer...
pause

REM Démarrer le serveur PHP intégré
echo.
echo Démarrage du serveur PHP sur http://localhost:8000
%PHP_PATH% -S localhost:8000

pause
