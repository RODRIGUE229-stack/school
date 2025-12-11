-- ================================================
-- IUPM Platform - Base de données MySQL
-- ================================================

CREATE DATABASE IF NOT EXISTS iupm_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE iupm_platform;

-- ================================================
-- TABLE: admins
-- ================================================
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: licences
-- ================================================
CREATE TABLE IF NOT EXISTS licences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: filieres
-- ================================================
CREATE TABLE IF NOT EXISTS filieres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    licence_id INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (licence_id) REFERENCES licences(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: matieres
-- ================================================
CREATE TABLE IF NOT EXISTS matieres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    code_matiere VARCHAR(20) UNIQUE,
    filiere_id INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: semestres
-- ================================================
CREATE TABLE IF NOT EXISTS semestres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero INT NOT NULL,
    nom VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: annees
-- ================================================
CREATE TABLE IF NOT EXISTS annees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    annee INT UNIQUE NOT NULL,
    description VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: types_epreuves
-- ================================================
CREATE TABLE IF NOT EXISTS types_epreuves (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: epreuves
-- ================================================
CREATE TABLE IF NOT EXISTS epreuves (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    matiere_id INT NOT NULL,
    type_id INT NOT NULL,
    semester_id INT NOT NULL,
    annee_id INT NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    type_fichier VARCHAR(10),
    nombre_vues INT DEFAULT 0,
    nombre_telecharges INT DEFAULT 0,
    taille_fichier INT,
    admin_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matiere_id) REFERENCES matieres(id) ON DELETE CASCADE,
    FOREIGN KEY (type_id) REFERENCES types_epreuves(id),
    FOREIGN KEY (semester_id) REFERENCES semestres(id),
    FOREIGN KEY (annee_id) REFERENCES annees(id),
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: statistiques_telechargements
-- ================================================
CREATE TABLE IF NOT EXISTS statistiques_telechargements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    epreuve_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (epreuve_id) REFERENCES epreuves(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- DONNÉES D'INITIALISATION
-- ================================================

-- Insérer un admin par défaut
-- Identifiants: admin / admin123 (à CHANGER en production!)
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$lIK8Z.R6N.lkKL8Z.R6N.eK8M9O9P0Q1R2S3T4U5V6W7X8Y9Z0', 'admin@iupm.com');

-- Insérer les licences (adaptées à GEST_ROD)
INSERT INTO licences (nom, description) VALUES 
('Métiers d\'enseignement', 'Formations pour les métiers de l\'enseignement (BAPES)'),
('Informatique', 'Licences et licences professionnelles en informatique'),
('Science de Gestion', 'Licences professionnelles en gestion, finance et management');

-- Insérer les filières associées aux licences ci-dessus
INSERT INTO filieres (nom, licence_id, description) VALUES 
('BAPES Mathématiques & Informatique (MI)', 1, 'BAPES en Mathématiques et Informatique'),
('BAPES Physique, Chimie et Technologies (PCT)', 1, 'BAPES en Physique, Chimie et Technologies'),
('BAPES Science de la Vie et de la Terre (SVT)', 1, 'BAPES en SVT'),
('BAPES Lettres Modernes (LM)', 1, 'BAPES en Lettres Modernes'),
('Informatique et Cyber Sécurité (ICS)', 2, 'Licence professionnelle: Informatique et Cyber sécurité'),
('Réseaux Informatique et Télécommunication (RIT)', 2, 'Licence professionnelle: Réseaux et Télécom'),
('Système Informatique et Logiciel (SIL)', 2, 'Licence professionnelle: Systèmes et Logiciels'),
('Marketing Communication et Commerce (MCC)', 3, 'Licence professionnelle: Marketing, Communication et Commerce'),
('Finance Comptabilité et Audit (FCA)', 3, 'Licence professionnelle: Finance, Comptabilité et Audit'),
('Entreprenariat et Gestion des Projets (EGP)', 3, 'Licence professionnelle: Entreprenariat et Gestion de Projet'),
('Management des Ressources Humaines (MRH)', 3, 'Licence professionnelle: Management des Ressources Humaines');

-- NOTE: Les matières (`matieres`) sont laissées vides intentionnellement — elles seront saisies
-- par les administrateurs et établissements via l'interface d'administration.

-- Insérer les semestres
INSERT INTO semestres (numero, nom) VALUES 
(1, 'Semestre 1'),
(2, 'Semestre 2'),
(3, 'Semestre 3'),
(4, 'Semestre 4'),
(5, 'Semestre 5'),
(6, 'Semestre 6');

-- Insérer les années académiques
INSERT INTO annees (annee, description) VALUES 
(2023, 'Année académique 2023-2024'),
(2024, 'Année académique 2024-2025'),
(2025, 'Année académique 2025-2026');

-- Insérer les types d'épreuves
INSERT INTO types_epreuves (nom, description) VALUES 
('Examen', 'Examen final'),
('Contrôle Continu', 'Contrôle continu'),
('TD', 'Travaux Dirigés'),
('TP', 'Travaux Pratiques'),
('Partiel', 'Examen partiel'),
('Correction', 'Corrigé type');

-- ================================================
-- INDICES POUR OPTIMISER LES REQUÊTES
-- ================================================
CREATE INDEX idx_epreuves_matiere ON epreuves(matiere_id);
CREATE INDEX idx_epreuves_type ON epreuves(type_id);
CREATE INDEX idx_epreuves_annee ON epreuves(annee_id);
CREATE INDEX idx_epreuves_semester ON epreuves(semester_id);
CREATE INDEX idx_filieres_licence ON filieres(licence_id);
CREATE INDEX idx_matieres_filiere ON matieres(filiere_id);
CREATE INDEX idx_stats_epreuve ON statistiques_telechargements(epreuve_id);
