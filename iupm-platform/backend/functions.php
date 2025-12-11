<?php
// ================================================
// IUPM Platform - Fonctions utilitaires
// ================================================

/**
 * Hashage sécurisé du mot de passe
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Vérification du mot de passe
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Connexion administrateur
 */
function loginAdmin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT id, username, email FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        return ['success' => false, 'message' => 'Identifiants invalides'];
    }
    
    $stmt = $pdo->prepare('SELECT password FROM admins WHERE id = ?');
    $stmt->execute([$admin['id']]);
    $passHash = $stmt->fetchColumn();
    
    if (!verifyPassword($password, $passHash)) {
        return ['success' => false, 'message' => 'Identifiants invalides'];
    }
    
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['logged_in'] = true;
    
    return ['success' => true, 'message' => 'Connexion réussie', 'admin' => $admin];
}

/**
 * Vérifier si un admin est connecté
 */
function isAdminLogged() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['admin_id']);
}

/**
 * Récupérer l'ID de l'admin connecté
 */
function getAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Déconnexion
 */
function logoutAdmin() {
    session_destroy();
    return ['success' => true, 'message' => 'Déconnexion réussie'];
}

/**
 * Obtenir toutes les épreuves avec filtres
 */
function getEpreuves($filters = []) {
    global $pdo;
    
    $query = 'SELECT 
                e.id, e.titre, e.type_fichier, e.chemin_fichier, 
                e.nombre_vues, e.nombre_telecharges, e.taille_fichier,
                e.created_at,
                m.nom AS matiere,
                t.nom AS type_epreuve,
                f.nom AS filiere,
                l.nom AS licence,
                s.numero AS semestre,
                a.annee
              FROM epreuves e
              LEFT JOIN matieres m ON e.matiere_id = m.id
              LEFT JOIN types_epreuves t ON e.type_id = t.id
              LEFT JOIN filieres f ON m.filiere_id = f.id
              LEFT JOIN licences l ON f.licence_id = l.id
              LEFT JOIN semestres s ON e.semester_id = s.id
              LEFT JOIN annees a ON e.annee_id = a.id
              WHERE 1=1';
    
    $params = [];
    
    if (!empty($filters['licence_id'])) {
        $query .= ' AND l.id = ?';
        $params[] = $filters['licence_id'];
    }
    
    if (!empty($filters['filiere_id'])) {
        $query .= ' AND f.id = ?';
        $params[] = $filters['filiere_id'];
    }
    
    if (!empty($filters['matiere_id'])) {
        $query .= ' AND m.id = ?';
        $params[] = $filters['matiere_id'];
    }
    
    if (!empty($filters['semestre_id'])) {
        $query .= ' AND s.id = ?';
        $params[] = $filters['semestre_id'];
    }
    
    if (!empty($filters['annee_id'])) {
        $query .= ' AND a.id = ?';
        $params[] = $filters['annee_id'];
    }
    
    $query .= ' ORDER BY e.created_at DESC';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}

/**
 * Incrémenter les vues d'une épreuve
 */
function incrementVues($epreuveId) {
    global $pdo;
    
    $stmt = $pdo->prepare('UPDATE epreuves SET nombre_vues = nombre_vues + 1 WHERE id = ?');
    return $stmt->execute([$epreuveId]);
}

/**
 * Incrémenter les téléchargements d'une épreuve
 */
function incrementTelechargements($epreuveId) {
    global $pdo;
    
    $stmt = $pdo->prepare('UPDATE epreuves SET nombre_telecharges = nombre_telecharges + 1 WHERE id = ?');
    $success = $stmt->execute([$epreuveId]);
    
    // Enregistrer la statistique
    if ($success) {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $pdo->prepare('INSERT INTO statistiques_telechargements (epreuve_id, ip_address, user_agent) VALUES (?, ?, ?)');
        $stmt->execute([$epreuveId, $ipAddress, $userAgent]);
    }
    
    return $success;
}

/**
 * Ajouter une nouvelle épreuve
 */
function addEpreuve($data) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    // Validation des données
    if (empty($data['titre']) || empty($data['matiere_id']) || empty($data['type_id'])) {
        return ['success' => false, 'message' => 'Données incomplètes'];
    }
    
    $stmt = $pdo->prepare('INSERT INTO epreuves 
                          (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    
    $success = $stmt->execute([
        $data['titre'],
        $data['matiere_id'],
        $data['type_id'],
        $data['semester_id'] ?? 1,
        $data['annee_id'] ?? 1,
        $data['chemin_fichier'],
        $data['type_fichier'],
        $data['taille_fichier'],
        getAdminId()
    ]);
    
    if ($success) {
        return ['success' => true, 'message' => 'Épreuve ajoutée avec succès', 'id' => $pdo->lastInsertId()];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'épreuve'];
}

/**
 * Supprimer une épreuve
 */
function deleteEpreuve($epreuveId) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    // Récupérer le chemin du fichier
    $stmt = $pdo->prepare('SELECT chemin_fichier FROM epreuves WHERE id = ?');
    $stmt->execute([$epreuveId]);
    $epreuve = $stmt->fetch();
    
    if (!$epreuve) {
        return ['success' => false, 'message' => 'Épreuve non trouvée'];
    }
    
    // Supprimer le fichier
    if (file_exists($epreuve['chemin_fichier'])) {
        unlink($epreuve['chemin_fichier']);
    }
    
    // Supprimer de la base de données
    $stmt = $pdo->prepare('DELETE FROM epreuves WHERE id = ?');
    $success = $stmt->execute([$epreuveId]);
    
    return $success ? 
        ['success' => true, 'message' => 'Épreuve supprimée'] : 
        ['success' => false, 'message' => 'Erreur lors de la suppression'];
}

/**
 * Obtenir les licences
 */
function getLicences() {
    global $pdo;
    return $pdo->query('SELECT * FROM licences ORDER BY nom')->fetchAll();
}

/**
 * Obtenir les filières par licence
 */
function getFilieresByLicence($licenceId) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM filieres WHERE licence_id = ? ORDER BY nom');
    $stmt->execute([$licenceId]);
    return $stmt->fetchAll();
}

/**
 * Obtenir les matières par filière
 */
function getMatieresByFiliere($filiereId) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM matieres WHERE filiere_id = ? ORDER BY nom');
    $stmt->execute([$filiereId]);
    return $stmt->fetchAll();
}

/**
 * Obtenir les semestres
 */
function getSemestres() {
    global $pdo;
    return $pdo->query('SELECT * FROM semestres ORDER BY numero')->fetchAll();
}

/**
 * Obtenir les années
 */
function getAnnees() {
    global $pdo;
    return $pdo->query('SELECT * FROM annees ORDER BY annee DESC')->fetchAll();
}

/**
 * Obtenir les types d'épreuves
 */
function getTypesEpreuves() {
    global $pdo;
    return $pdo->query('SELECT * FROM types_epreuves ORDER BY nom')->fetchAll();
}

/**
 * Traiter l'upload d'un fichier
 */
function uploadFile($file) {
    $allowedExtensions = ALLOWED_EXTENSIONS;
    $maxSize = MAX_FILE_SIZE;
    $uploadDir = UPLOAD_DIR;
    
    if (!isset($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Aucun fichier fourni'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Fichier trop volumineux'];
    }
    
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedExtensions)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé'];
    }
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileName = uniqid('epreuve_') . '.' . $fileExt;
    $filePath = $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return [
            'success' => true, 
            'message' => 'Fichier uploadé',
            'filename' => $fileName,
            'filepath' => $filePath,
            'url' => BASE_URL . '/backend/uploads/' . $fileName,
            'size' => $file['size'],
            'extension' => $fileExt
        ];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'upload'];
}

/**
 * Obtenir les statistiques globales
 */
function getStatistiques() {
    global $pdo;
    
    $stats = [];
    
    // Total d'épreuves
    $stats['total_epreuves'] = $pdo->query('SELECT COUNT(*) FROM epreuves')->fetchColumn();
    
    // Total vues
    $stats['total_vues'] = $pdo->query('SELECT COALESCE(SUM(nombre_vues), 0) FROM epreuves')->fetchColumn();
    
    // Total téléchargements
    $stats['total_telecharges'] = $pdo->query('SELECT COALESCE(SUM(nombre_telecharges), 0) FROM epreuves')->fetchColumn();
    
    // Top 5 épreuves
    $stmt = $pdo->query('SELECT id, titre, nombre_vues, nombre_telecharges FROM epreuves ORDER BY nombre_telecharges DESC LIMIT 5');
    $stats['top_epreuves'] = $stmt->fetchAll();
    
    // Épreuves par année
    $stmt = $pdo->query('SELECT a.annee, COUNT(*) as total FROM epreuves e LEFT JOIN annees a ON e.annee_id = a.id GROUP BY a.annee ORDER BY a.annee DESC');
    $stats['epreuves_par_annee'] = $stmt->fetchAll();
    
    return $stats;
}

/**
 * Ajouter une licence
 */
function addLicence($data) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    if (empty($data['nom'])) {
        return ['success' => false, 'message' => 'Nom de licence requis'];
    }
    
    $stmt = $pdo->prepare('INSERT INTO licences (nom, description) VALUES (?, ?)');
    $success = $stmt->execute([$data['nom'], $data['description'] ?? '']);
    
    if ($success) {
        return ['success' => true, 'message' => 'Licence ajoutée', 'id' => $pdo->lastInsertId()];
    }
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
}

/**
 * Ajouter une filière
 */
function addFiliere($data) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    if (empty($data['nom']) || empty($data['licence_id'])) {
        return ['success' => false, 'message' => 'Nom et licence requis'];
    }
    
    $stmt = $pdo->prepare('INSERT INTO filieres (nom, licence_id, description) VALUES (?, ?, ?)');
    $success = $stmt->execute([$data['nom'], $data['licence_id'], $data['description'] ?? '']);
    
    if ($success) {
        return ['success' => true, 'message' => 'Filière ajoutée', 'id' => $pdo->lastInsertId()];
    }
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
}

/**
 * Ajouter une matière
 */
function addMatiere($data) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    if (empty($data['nom']) || empty($data['filiere_id'])) {
        return ['success' => false, 'message' => 'Nom et filière requis'];
    }
    
    $stmt = $pdo->prepare('INSERT INTO matieres (nom, code_matiere, filiere_id, description) VALUES (?, ?, ?, ?)');
    $success = $stmt->execute([
        $data['nom'], 
        $data['code_matiere'] ?? '',
        $data['filiere_id'],
        $data['description'] ?? ''
    ]);
    
    if ($success) {
        return ['success' => true, 'message' => 'Matière ajoutée', 'id' => $pdo->lastInsertId()];
    }
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
}

/**
 * Ajouter une année académique
 */
function addAnnee($data) {
    global $pdo;
    
    if (!isAdminLogged()) {
        return ['success' => false, 'message' => 'Non autorisé'];
    }
    
    if (empty($data['annee'])) {
        return ['success' => false, 'message' => 'Année requise'];
    }
    
    $stmt = $pdo->prepare('INSERT INTO annees (annee, description) VALUES (?, ?)');
    $success = $stmt->execute([$data['annee'], $data['description'] ?? '']);
    
    if ($success) {
        return ['success' => true, 'message' => 'Année ajoutée', 'id' => $pdo->lastInsertId()];
    }
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
}

/**
 * Nettoyer les données en entrée
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
