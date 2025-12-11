<?php
// ================================================
// IUPM Platform - API REST
// ================================================

require_once 'config.php';
require_once 'functions.php';

// Récupérer la méthode et l'action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // ====== AUTHENTIFICATION ======
        case 'login':
            if ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                $username = sanitize($data['username'] ?? '');
                $password = $data['password'] ?? '';
                
                if (empty($username) || empty($password)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
                    break;
                }
                
                $result = loginAdmin($username, $password);
                echo json_encode($result);
            }
            break;
        
        case 'logout':
            $result = logoutAdmin();
            echo json_encode($result);
            break;
        
        case 'check_auth':
            if (isAdminLogged()) {
                echo json_encode([
                    'success' => true,
                    'authenticated' => true,
                    'admin' => [
                        'id' => $_SESSION['admin_id'],
                        'username' => $_SESSION['admin_username'],
                        'email' => $_SESSION['admin_email']
                    ]
                ]);
            } else {
                echo json_encode(['success' => true, 'authenticated' => false]);
            }
            break;
        
        // ====== GESTION DES ÉPREUVES ======
        case 'get_epreuves':
            $filters = [
                'licence_id' => $_GET['licence_id'] ?? null,
                'filiere_id' => $_GET['filiere_id'] ?? null,
                'matiere_id' => $_GET['matiere_id'] ?? null,
                'semestre_id' => $_GET['semestre_id'] ?? null,
                'annee_id' => $_GET['annee_id'] ?? null
            ];
            
            $epreuves = getEpreuves($filters);
            echo json_encode(['success' => true, 'epreuves' => $epreuves]);
            break;
        
        case 'get_epreuve':
            $epreuveId = (int)($_GET['id'] ?? 0);
            
            if ($epreuveId <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID invalide']);
                break;
            }
            
            incrementVues($epreuveId);
            $epreuves = getEpreuves(['id' => $epreuveId]);
            echo json_encode(['success' => true, 'epreuve' => $epreuves[0] ?? null]);
            break;
        
        case 'add_epreuve':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                
                $data = json_decode(file_get_contents('php://input'), true);
                $result = addEpreuve($data);
                echo json_encode($result);
            }
            break;
        
        case 'delete_epreuve':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                
                $data = json_decode(file_get_contents('php://input'), true);
                $epreuveId = $data['id'] ?? 0;
                
                if ($epreuveId <= 0) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID invalide']);
                    break;
                }
                
                $result = deleteEpreuve($epreuveId);
                echo json_encode($result);
            }
            break;
        
        case 'telecharger':
            $epreuveId = (int)($_GET['id'] ?? 0);
            
            if ($epreuveId <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID invalide']);
                break;
            }
            
            incrementTelechargements($epreuveId);
            
            global $pdo;
            $stmt = $pdo->prepare('SELECT chemin_fichier, titre FROM epreuves WHERE id = ?');
            $stmt->execute([$epreuveId]);
            $epreuve = $stmt->fetch();
            
            if (!$epreuve) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Fichier non trouvé']);
                break;
            }
            
            // Construire chemin absolu sécurisé vers uploads
            $filePath = $epreuve['chemin_fichier'];
            // Si chemin relatif (commence par "uploads"), résoudre par rapport à ce dossier
            if (!preg_match('#^([a-zA-Z]:\\|/)#', $filePath)) {
                $filePath = __DIR__ . DIRECTORY_SEPARATOR . ltrim($filePath, '\\/');
            }

            if (file_exists($filePath) && is_file($filePath)) {
                // Détecter le mime type si possible
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = $finfo ? finfo_file($finfo, $filePath) : 'application/octet-stream';
                if ($finfo) finfo_close($finfo);

                // Nom de fichier sûr: utiliser le nom de fichier réel
                $downloadName = basename($filePath);

                header('Content-Description: File Transfer');
                header('Content-Type: ' . $mime);
                header('Content-Disposition: attachment; filename="' . $downloadName . '"');
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));

                // Flush output buffers and stream the file
                if (ob_get_level()) ob_end_clean();
                readfile($filePath);
                exit;
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Fichier introuvable']);
            }
            break;
        
        // ====== UPLOAD DE FICHIER ======
        case 'upload':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                
                if (!isset($_FILES['file'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Aucun fichier fourni']);
                    break;
                }
                
                $result = uploadFile($_FILES['file']);
                echo json_encode($result);
            }
            break;
        
        // ====== DONNÉES DE RÉFÉRENCE ======
        case 'get_licences':
            $licences = getLicences();
            echo json_encode(['success' => true, 'licences' => $licences]);
            break;
        
        case 'get_filieres':
            $licenceId = (int)($_GET['licence_id'] ?? 0);
            $filieres = $licenceId ? getFilieresByLicence($licenceId) : [];
            echo json_encode(['success' => true, 'filieres' => $filieres]);
            break;
        
        case 'get_matieres':
            $filiereId = (int)($_GET['filiere_id'] ?? 0);
            $matieres = $filiereId ? getMatieresByFiliere($filiereId) : [];
            echo json_encode(['success' => true, 'matieres' => $matieres]);
            break;
        
        case 'get_semestres':
            $semestres = getSemestres();
            echo json_encode(['success' => true, 'semestres' => $semestres]);
            break;
        
        case 'get_annees':
            $annees = getAnnees();
            echo json_encode(['success' => true, 'annees' => $annees]);
            break;
        
        case 'get_types_epreuves':
            $types = getTypesEpreuves();
            echo json_encode(['success' => true, 'types' => $types]);
            break;
        
        // ====== CRÉATION DE RÉFÉRENCES (Admin) ======
        case 'add_licence':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                $data = json_decode(file_get_contents('php://input'), true);
                $result = addLicence($data);
                echo json_encode($result);
            }
            break;
        
        case 'add_filiere':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                $data = json_decode(file_get_contents('php://input'), true);
                $result = addFiliere($data);
                echo json_encode($result);
            }
            break;
        
        case 'add_matiere':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                $data = json_decode(file_get_contents('php://input'), true);
                $result = addMatiere($data);
                echo json_encode($result);
            }
            break;
        
        case 'add_annee':
            if ($method === 'POST') {
                if (!isAdminLogged()) {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                    break;
                }
                $data = json_decode(file_get_contents('php://input'), true);
                $result = addAnnee($data);
                echo json_encode($result);
            }
            break;
        
        // ====== STATISTIQUES ======
        case 'get_statistiques':
            if (!isAdminLogged()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                break;
            }
            
            $stats = getStatistiques();
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;
        
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Action non trouvée']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
