#!/usr/bin/env php
<?php
/**
 * Script de test - Ajouter des données de test automatiquement
 * Utilise l'API pour tester l'ajout de licence, filière, matière, année, et épreuve
 * 
 * Usage: php test_add_data.php
 */

define('API_URL', 'http://localhost/school/iupm-platform/backend');

// Simule une session admin pour les tests
// Dans un vrai contexte, cette session serait établie après login
session_start();
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'admin';
$_SESSION['logged_in'] = true;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  Test d'ajout automatique de données                       ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// 1. Ajouter une licence
echo "1. Ajout d'une licence...\n";
$licenseCurl = curl_init();
curl_setopt_array($licenseCurl, [
    CURLOPT_URL => API_URL . '/api.php?action=add_licence',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'nom' => 'Licence Informatique',
        'description' => 'Licence en Informatique et Systèmes'
    ]),
    CURLOPT_COOKIE => 'PHPSESSID=' . session_id()
]);
$licenseResponse = curl_exec($licenseCurl);
$licenseData = json_decode($licenseResponse, true);
echo "   Réponse: " . ($licenseData['success'] ? "✓ " . $licenseData['message'] : "✗ " . $licenseData['message']) . "\n";
$licenseId = $licenseData['id'] ?? 0;

if (!$licenseId) {
    echo "   ERREUR: Impossible de récupérer l'ID de licence\n";
    echo "   Réponse brute: $licenseResponse\n";
    exit(1);
}
echo "   ID Licence: $licenseId\n\n";
curl_close($licenseCurl);

// 2. Ajouter une filière
echo "2. Ajout d'une filière...\n";
$filiereCurl = curl_init();
curl_setopt_array($filiereCurl, [
    CURLOPT_URL => API_URL . '/api.php?action=add_filiere',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'nom' => 'Développement Web',
        'licence_id' => $licenseId,
        'description' => 'Spécialisation en développement web'
    ]),
    CURLOPT_COOKIE => 'PHPSESSID=' . session_id()
]);
$filiereResponse = curl_exec($filiereCurl);
$filiereData = json_decode($filiereResponse, true);
echo "   Réponse: " . ($filiereData['success'] ? "✓ " . $filiereData['message'] : "✗ " . $filiereData['message']) . "\n";
$filiereId = $filiereData['id'] ?? 0;
echo "   ID Filière: $filiereId\n\n";
curl_close($filiereCurl);

// 3. Ajouter une matière
echo "3. Ajout d'une matière...\n";
$matiereCurl = curl_init();
curl_setopt_array($matiereCurl, [
    CURLOPT_URL => API_URL . '/api.php?action=add_matiere',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'nom' => 'HTML/CSS Avancé',
        'code_matiere' => 'WEB201',
        'filiere_id' => $filiereId,
        'description' => 'Fondamentaux avancés du développement web'
    ]),
    CURLOPT_COOKIE => 'PHPSESSID=' . session_id()
]);
$matiereResponse = curl_exec($matiereCurl);
$matiereData = json_decode($matiereResponse, true);
echo "   Réponse: " . ($matiereData['success'] ? "✓ " . $matiereData['message'] : "✗ " . $matiereData['message']) . "\n";
$matiereId = $matiereData['id'] ?? 0;
echo "   ID Matière: $matiereId\n\n";
curl_close($matiereCurl);

// 4. Ajouter une année
echo "4. Ajout d'une année académique...\n";
$anneeCurl = curl_init();
curl_setopt_array($anneeCurl, [
    CURLOPT_URL => API_URL . '/api.php?action=add_annee',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'annee' => 2025,
        'description' => 'Année académique 2025-2026'
    ]),
    CURLOPT_COOKIE => 'PHPSESSID=' . session_id()
]);
$anneeResponse = curl_exec($anneeCurl);
$anneeData = json_decode($anneeResponse, true);
echo "   Réponse: " . ($anneeData['success'] ? "✓ " . $anneeData['message'] : "✗ " . $anneeData['message']) . "\n";
$anneeId = $anneeData['id'] ?? 0;
echo "   ID Année: $anneeId\n\n";
curl_close($anneeCurl);

// 5. Vérifier les données
echo "5. Vérification des données ajoutées...\n";
$checkCurl = curl_init();
curl_setopt_array($checkCurl, [
    CURLOPT_URL => API_URL . '/api.php?action=get_licences',
    CURLOPT_RETURNTRANSFER => true,
]);
$checkResponse = curl_exec($checkCurl);
$checkData = json_decode($checkResponse, true);
echo "   Licences: " . count($checkData['licences']) . "\n";
curl_close($checkCurl);

echo "\n✓ Test d'ajout automatique terminé!\n";
echo "\nRésumé:\n";
echo "  Licence ID: $licenseId\n";
echo "  Filière ID: $filiereId\n";
echo "  Matière ID: $matiereId\n";
echo "  Année ID: $anneeId\n";
?>
