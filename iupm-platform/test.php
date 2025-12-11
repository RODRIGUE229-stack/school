<?php
// ================================================
// IUPM Platform - Test d'installation
// ================================================

echo "<!DOCTYPE html>";
echo "<html lang='fr'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>IUPM Platform - Vérification d'installation</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }";
echo ".container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }";
echo "h1 { color: #667eea; }";
echo ".check { padding: 10px; margin: 10px 0; border-radius: 4px; }";
echo ".ok { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }";
echo ".error { background: #f8d7da; color: #721c24; border-left: 4px solid #f5c6cb; }";
echo ".warning { background: #fff3cd; color: #856404; border-left: 4px solid #ffc107; }";
echo "code { background: #f1f1f1; padding: 2px 6px; border-radius: 3px; }";
echo "pre { background: #f1f1f1; padding: 10px; border-radius: 4px; overflow-x: auto; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";
echo "<h1>🔍 Vérification d'installation IUPM Platform</h1>";

$checks = [];

// PHP Version
$php_version = phpversion();
$checks[] = [
    'name' => 'Version PHP',
    'result' => version_compare($php_version, '7.4.0', '>='),
    'details' => "PHP " . $php_version,
    'required' => 'PHP 7.4+'
];

// PDO
$checks[] = [
    'name' => 'Extension PDO',
    'result' => extension_loaded('pdo'),
    'details' => extension_loaded('pdo') ? 'Installée' : 'Non trouvée',
];

// PDO MySQL
$checks[] = [
    'name' => 'Pilote PDO MySQL',
    'result' => extension_loaded('pdo_mysql'),
    'details' => extension_loaded('pdo_mysql') ? 'Installée' : 'Non trouvée',
];

// Fichiers importants
$files = [
    'backend/config.php' => 'Configuration',
    'backend/functions.php' => 'Fonctions',
    'backend/api.php' => 'API',
    'frontend/index.html' => 'Interface Étudiants',
    'frontend/admin.html' => 'Dashboard Admin',
    'frontend/css/style.css' => 'Feuille de styles',
    'frontend/js/main.js' => 'JavaScript',
    'database/iupm.sql' => 'Script SQL'
];

foreach ($files as $file => $name) {
    $exists = file_exists(__DIR__ . '/' . $file);
    $checks[] = [
        'name' => "Fichier: $name",
        'result' => $exists,
        'details' => $exists ? "✓ Trouvé" : "✗ Manquant",
        'file' => $file
    ];
}

// Dossier uploads
$uploads_dir = __DIR__ . '/backend/uploads';
$uploads_writable = is_dir($uploads_dir) && is_writable($uploads_dir);
$checks[] = [
    'name' => 'Dossier backend/uploads',
    'result' => $uploads_writable,
    'details' => $uploads_writable ? "✓ Accessible en écriture" : "✗ Non accessible",
];

// Afficher les résultats
$all_ok = true;
foreach ($checks as $check) {
    $class = $check['result'] ? 'ok' : 'error';
    $status = $check['result'] ? '✅' : '❌';
    echo "<div class='check $class'>";
    echo "<strong>$status " . $check['name'] . "</strong><br>";
    echo "Détails: " . $check['details'];
    if (isset($check['required'])) {
        echo "<br>Requis: " . $check['required'];
    }
    echo "</div>";
    
    if (!$check['result']) {
        $all_ok = false;
    }
}

// Test de connexion à la base de données
echo "<h2>Test de connexion à la base de données</h2>";

if (extension_loaded('pdo_mysql')) {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;charset=utf8mb4",
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        // Vérifier la base de données
        try {
            $pdo->selectdb('iupm_platform');
            echo "<div class='check ok'>";
            echo "<strong>✅ Connexion à la base de données</strong><br>";
            echo "Base de données <code>iupm_platform</code> trouvée et accessible";
            echo "</div>";
            
            // Vérifier les tables
            $tables = [
                'admins' => 'Administrateurs',
                'licences' => 'Licences',
                'filieres' => 'Filières',
                'matieres' => 'Matières',
                'semestres' => 'Semestres',
                'annees' => 'Années',
                'types_epreuves' => 'Types d\'épreuves',
                'epreuves' => 'Épreuves'
            ];
            
            foreach ($tables as $table => $name) {
                try {
                    $result = $pdo->query("SELECT 1 FROM $table LIMIT 1");
                    echo "<div class='check ok'>";
                    echo "<strong>✅ Table $name</strong><br>";
                    echo "Table <code>$table</code> trouvée";
                    echo "</div>";
                } catch (Exception $e) {
                    echo "<div class='check error'>";
                    echo "<strong>❌ Table $name</strong><br>";
                    echo "Table <code>$table</code> non trouvée";
                    echo "</div>";
                    $all_ok = false;
                }
            }
        } catch (Exception $e) {
            echo "<div class='check error'>";
            echo "<strong>❌ Base de données manquante</strong><br>";
            echo "Veuillez importer <code>database/iupm.sql</code>";
            echo "</div>";
            $all_ok = false;
        }
    } catch (Exception $e) {
        echo "<div class='check error'>";
        echo "<strong>❌ Connexion échouée</strong><br>";
        echo "Erreur: " . $e->getMessage();
        echo "<br><br>Vérifiez vos identifiants dans <code>backend/config.php</code>";
        echo "</div>";
        $all_ok = false;
    }
}

// Résumé
echo "<h2>Résumé</h2>";
if ($all_ok) {
    echo "<div class='check ok'>";
    echo "<strong>✅ Installation réussie!</strong><br>";
    echo "Tous les prérequis sont satisfaits.<br><br>";
    echo "<strong>Prochaines étapes:</strong><br>";
    echo "1. Accédez à <a href='index.html'>l'accueil</a><br>";
    echo "2. Connectez-vous au <a href='admin.html'>dashboard admin</a> avec:<br>";
    echo "   • Utilisateur: <code>admin</code><br>";
    echo "   • Mot de passe: <code>admin123</code><br>";
    echo "3. ⚠️ Changez le mot de passe au premier login";
    echo "</div>";
} else {
    echo "<div class='check error'>";
    echo "<strong>❌ Configuration incomplète</strong><br>";
    echo "Veuillez corriger les erreurs ci-dessus avant de continuer.";
    echo "</div>";
}

echo "</div>";
echo "</body>";
echo "</html>";
