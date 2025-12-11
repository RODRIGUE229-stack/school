#!/usr/bin/env php
<?php
/**
 * Script de Vérification Complète - IUPM Platform
 * Exécuter: php verify_setup.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$COLORS = [
    'reset' => "\033[0m",
    'red' => "\033[31m",
    'green' => "\033[32m",
    'yellow' => "\033[33m",
    'blue' => "\033[34m",
    'cyan' => "\033[36m",
];

function print_title($text) {
    echo "\n" . str_repeat("═", 50) . "\n";
    echo "  " . $text . "\n";
    echo str_repeat("═", 50) . "\n";
}

function print_section($text) {
    echo "\n📋 " . $text . "\n";
    echo str_repeat("─", 50) . "\n";
}

function print_success($text) {
    echo "  ✓ " . $text . "\n";
}

function print_error($text) {
    echo "  ✗ " . $text . "\n";
}

function print_warning($text) {
    echo "  ⚠ " . $text . "\n";
}

function print_info($text) {
    echo "  ℹ " . $text . "\n";
}

// ===== VÉRIFICATIONS =====

$checks = [
    'php' => false,
    'mysql' => false,
    'database' => false,
    'tables' => false,
    'admins' => false,
    'data' => false,
    'uploads' => false,
];

print_title("VÉRIFICATION DE CONFIGURATION - IUPM PLATFORM");

// 1. Vérifier PHP
print_section("1. Vérification de PHP");
$phpVersion = phpversion();
print_info("Version PHP: " . $phpVersion);

$extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
$missingExt = [];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        print_success("Extension " . $ext . " disponible");
    } else {
        print_error("Extension " . $ext . " manquante");
        $missingExt[] = $ext;
    }
}
$checks['php'] = empty($missingExt);

// 2. Vérifier MySQL
print_section("2. Vérification de MySQL");
try {
    $pdo = new PDO(
        "mysql:host=localhost;port=3306;charset=utf8mb4",
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    $mysqlVersion = $pdo->query("SELECT VERSION()")->fetchColumn();
    print_success("Connexion MySQL réussie");
    print_info("Version MySQL: " . $mysqlVersion);
    $checks['mysql'] = true;
} catch (PDOException $e) {
    print_error("Connexion MySQL échouée: " . $e->getMessage());
    $checks['mysql'] = false;
    exit(1);
}

// 3. Vérifier la base de données
print_section("3. Vérification de la Base de Données");
try {
    $dbTest = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'iupm_platform'")->fetch();
    if ($dbTest) {
        print_success("Base de données 'iupm_platform' existe");
        $checks['database'] = true;
    } else {
        print_error("Base de données 'iupm_platform' introuvable");
        $checks['database'] = false;
    }
} catch (Exception $e) {
    print_error("Erreur: " . $e->getMessage());
    $checks['database'] = false;
}

// 4. Vérifier les tables
print_section("4. Vérification des Tables");
if ($checks['database']) {
    try {
        $pdo->query("USE iupm_platform");
        $tables = ['admins', 'licences', 'filieres', 'matieres', 'semestres', 'annees', 'types_epreuves', 'epreuves', 'statistiques_telechargements'];
        $missingTables = [];
        
        foreach ($tables as $table) {
            $result = $pdo->query("SHOW TABLES LIKE '$table'")->fetch();
            if ($result) {
                print_success("Table '$table' existe");
            } else {
                print_error("Table '$table' introuvable");
                $missingTables[] = $table;
            }
        }
        $checks['tables'] = empty($missingTables);
    } catch (Exception $e) {
        print_error("Erreur: " . $e->getMessage());
        $checks['tables'] = false;
    }
}

// 5. Vérifier les admins
print_section("5. Vérification des Admins");
if ($checks['tables']) {
    try {
        $admins = $pdo->query("SELECT id, username, email FROM admins")->fetchAll();
        if (count($admins) > 0) {
            print_success("Nombre d'admins: " . count($admins));
            foreach ($admins as $admin) {
                print_info("- {$admin['username']} ({$admin['email']})");
            }
            $checks['admins'] = true;
        } else {
            print_error("Aucun admin trouvé");
            $checks['admins'] = false;
        }
    } catch (Exception $e) {
        print_error("Erreur: " . $e->getMessage());
        $checks['admins'] = false;
    }
}

// 6. Vérifier les données
print_section("6. Vérification des Données");
if ($checks['tables']) {
    try {
        $stats = [
            'admins' => $pdo->query("SELECT COUNT(*) as c FROM admins")->fetch()['c'],
            'licences' => $pdo->query("SELECT COUNT(*) as c FROM licences")->fetch()['c'],
            'filieres' => $pdo->query("SELECT COUNT(*) as c FROM filieres")->fetch()['c'],
            'matieres' => $pdo->query("SELECT COUNT(*) as c FROM matieres")->fetch()['c'],
            'semestres' => $pdo->query("SELECT COUNT(*) as c FROM semestres")->fetch()['c'],
            'annees' => $pdo->query("SELECT COUNT(*) as c FROM annees")->fetch()['c'],
            'types_epreuves' => $pdo->query("SELECT COUNT(*) as c FROM types_epreuves")->fetch()['c'],
            'epreuves' => $pdo->query("SELECT COUNT(*) as c FROM epreuves")->fetch()['c'],
        ];
        
        $totalRecords = array_sum($stats);
        if ($totalRecords > 0) {
            print_success("Total d'enregistrements: " . $totalRecords);
            foreach ($stats as $table => $count) {
                print_info("  $table: $count");
            }
            $checks['data'] = true;
        } else {
            print_warning("Aucune donnée trouvée");
            $checks['data'] = false;
        }
    } catch (Exception $e) {
        print_error("Erreur: " . $e->getMessage());
        $checks['data'] = false;
    }
}

// 7. Vérifier les uploads
print_section("7. Vérification du Répertoire Uploads");
$uploadDir = __DIR__ . '/backend/uploads';
if (is_dir($uploadDir)) {
    print_success("Répertoire uploads existe");
    if (is_writable($uploadDir)) {
        print_success("Répertoire uploads est accessible en écriture");
        $checks['uploads'] = true;
    } else {
        print_error("Répertoire uploads n'est pas accessible en écriture");
        $checks['uploads'] = false;
    }
} else {
    print_warning("Répertoire uploads n'existe pas, création...");
    if (mkdir($uploadDir, 0755, true)) {
        print_success("Répertoire uploads créé");
        $checks['uploads'] = true;
    } else {
        print_error("Impossible de créer le répertoire uploads");
        $checks['uploads'] = false;
    }
}

// ===== RÉSUMÉ =====
print_section("RÉSUMÉ");

$passed = 0;
$total = count($checks);

foreach ($checks as $check => $status) {
    if ($status) {
        print_success(ucfirst($check));
        $passed++;
    } else {
        print_error(ucfirst($check));
    }
}

echo "\n";
echo "Résultats: $passed/$total ✓\n";

if ($passed === $total) {
    echo "\n✓ Configuration complète et validée!\n";
    print_section("Credentials de Test");
    echo "\nUsername: admin\n";
    echo "Password: AdminSecure2024!\n";
    echo "\nAlternatives:\n";
    echo "  - coordinateur / Coord2024Secure@\n";
    echo "  - gestionnaire / Gestion2024@Secure\n";
    print_section("Démarrage");
    echo "\nPour démarrer le serveur:\n";
    echo "  php -S localhost:8000\n";
    echo "\nAccès:\n";
    echo "  http://localhost:8000/school/iupm-platform/frontend/\n";
} else {
    echo "\n✗ Certaines vérifications ont échoué.\n";
    echo "Veuillez corriger les erreurs avant de continuer.\n";
}

echo "\n";
?>
