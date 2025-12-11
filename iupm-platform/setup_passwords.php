<?php
/**
 * Script de configuration des mots de passe sécurisés
 * À exécuter une seule fois pour initialiser le système
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'iupm_platform');
define('DB_PORT', 3306);

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "✓ Connexion à la base de données réussie\n";
    
    // Mots de passe sécurisés à définir
    $passwords = [
        1 => ['username' => 'admin', 'password' => 'AdminSecure2024!', 'email' => 'admin@iupm.com'],
        2 => ['username' => 'coordinateur', 'password' => 'Coord2024Secure@', 'email' => 'coord@iupm.com'],
        3 => ['username' => 'gestionnaire', 'password' => 'Gestion2024@Secure', 'email' => 'gestionnaire@iupm.com']
    ];
    
    echo "\n=== Mise à jour des mots de passe ===\n";
    
    foreach ($passwords as $id => $data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 10]);
        
        $stmt = $pdo->prepare("UPDATE admins SET password = ?, email = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $data['email'], $id]);
        
        echo "✓ Admin '{$data['username']}' mis à jour\n";
        echo "  - Mot de passe: {$data['password']}\n";
        echo "  - Email: {$data['email']}\n";
    }
    
    // Vérifier les admins
    echo "\n=== Vérification des admins ===\n";
    $stmt = $pdo->query("SELECT id, username, email FROM admins");
    $admins = $stmt->fetchAll();
    
    foreach ($admins as $admin) {
        echo "ID: {$admin['id']} | Username: {$admin['username']} | Email: {$admin['email']}\n";
    }
    
    echo "\n✓ Configuration des mots de passe terminée!\n";
    echo "\nCredentials pour test:\n";
    echo "================================\n";
    foreach ($passwords as $id => $data) {
        echo "Username: {$data['username']}\n";
        echo "Password: {$data['password']}\n";
        echo "---\n";
    }
    echo "================================\n";
    
} catch (PDOException $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}

// Vérifier les tables
echo "\n=== Statistiques de la base de données ===\n";
try {
    $tables = [
        'admins' => 'SELECT COUNT(*) as count FROM admins',
        'licences' => 'SELECT COUNT(*) as count FROM licences',
        'filieres' => 'SELECT COUNT(*) as count FROM filieres',
        'matieres' => 'SELECT COUNT(*) as count FROM matieres',
        'semestres' => 'SELECT COUNT(*) as count FROM semestres',
        'annees' => 'SELECT COUNT(*) as count FROM annees',
        'types_epreuves' => 'SELECT COUNT(*) as count FROM types_epreuves',
        'epreuves' => 'SELECT COUNT(*) as count FROM epreuves'
    ];
    
    foreach ($tables as $table => $query) {
        $result = $pdo->query($query)->fetch();
        echo "Table '$table': {$result['count']} enregistrements\n";
    }
} catch (Exception $e) {
    echo "Erreur lors de la vérification: " . $e->getMessage() . "\n";
}

echo "\n✓ Setup terminé avec succès!\n";
?>
