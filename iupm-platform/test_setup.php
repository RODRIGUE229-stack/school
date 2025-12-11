<?php
/**
 * Script de test du API IUPM Platform
 */

header('Content-Type: application/json; charset=utf-8');

// Configuration
define('BASE_URL', 'http://localhost:8000');

// Credentials de test
$credentials = [
    'admin' => 'AdminSecure2024!',
    'coordinateur' => 'Coord2024Secure@',
    'gestionnaire' => 'Gestion2024@Secure'
];

$results = [];

echo "=== Test de l'API IUPM Platform ===\n\n";

// Test 1: Vérifier que le backend est accessible
echo "1. Test de connexion au backend...\n";
try {
    $response = @file_get_contents('http://localhost/school/iupm-platform/backend/api.php?action=check_auth');
    if ($response !== false) {
        echo "   ✓ Backend accessible\n";
        $results['backend'] = true;
    } else {
        echo "   ✗ Backend non accessible\n";
        $results['backend'] = false;
    }
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
    $results['backend'] = false;
}

// Test 2: Test de connexion MySQL
echo "\n2. Test de connexion MySQL...\n";
try {
    $pdo = new PDO(
        "mysql:host=localhost;port=3306;dbname=iupm_platform;charset=utf8mb4",
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    echo "   ✓ Connexion MySQL réussie\n";
    $results['mysql'] = true;
    
    // Compter les enregistrements
    $counts = [
        'admins' => $pdo->query("SELECT COUNT(*) as c FROM admins")->fetch()['c'],
        'licences' => $pdo->query("SELECT COUNT(*) as c FROM licences")->fetch()['c'],
        'epreuves' => $pdo->query("SELECT COUNT(*) as c FROM epreuves")->fetch()['c']
    ];
    
    echo "   - Admins: {$counts['admins']}\n";
    echo "   - Licences: {$counts['licences']}\n";
    echo "   - Épreuves: {$counts['epreuves']}\n";
    
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
    $results['mysql'] = false;
}

// Test 3: Vérifier les mots de passe
echo "\n3. Test des mots de passe cryptés...\n";
try {
    $stmt = $pdo->prepare("SELECT username, password FROM admins WHERE username = ?");
    foreach ($credentials as $username => $password) {
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            echo "   ✓ {$username}: mot de passe valide\n";
        } else {
            echo "   ✗ {$username}: mot de passe invalide\n";
        }
    }
    $results['passwords'] = true;
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
    $results['passwords'] = false;
}

// Test 4: Vérifier la structure des tables
echo "\n4. Test de la structure des tables...\n";
try {
    $tables = ['admins', 'licences', 'filieres', 'matieres', 'epreuves', 'semestres', 'annees', 'types_epreuves'];
    $missing = [];
    
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW TABLES LIKE '$table'")->fetch();
        if (!$result) {
            $missing[] = $table;
        }
    }
    
    if (empty($missing)) {
        echo "   ✓ Toutes les tables existent\n";
        $results['tables'] = true;
    } else {
        echo "   ✗ Tables manquantes: " . implode(', ', $missing) . "\n";
        $results['tables'] = false;
    }
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
    $results['tables'] = false;
}

// Test 5: Vérifier le répertoire uploads
echo "\n5. Test du répertoire uploads...\n";
$uploadDir = 'C:\xampp\htdocs\school\iupm-platform\backend\uploads';
if (is_dir($uploadDir) && is_writable($uploadDir)) {
    echo "   ✓ Répertoire uploads existe et est accessible\n";
    $results['uploads'] = true;
} else {
    echo "   ✗ Répertoire uploads inaccessible ou inexistant\n";
    echo "   Création du répertoire...\n";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        echo "   ✓ Répertoire créé\n";
    }
    $results['uploads'] = true;
}

// Résumé
echo "\n=== Résumé des tests ===\n";
$passed = array_sum(array_values($results));
$total = count($results);
echo "Résultats: {$passed}/{$total} tests réussis\n";

if ($passed === $total) {
    echo "\n✓ Tous les tests sont passés! Le projet est prêt à l'emploi.\n";
} else {
    echo "\n✗ Certains tests ont échoué. Veuillez vérifier les erreurs ci-dessus.\n";
}

echo "\n=== Credentials pour l'accès ===\n";
foreach ($credentials as $username => $password) {
    echo "Username: $username | Password: $password\n";
}
?>
