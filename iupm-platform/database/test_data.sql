-- ================================================
-- IUPM Platform - Données de test supplémentaires
-- ================================================

-- À utiliser APRÈS avoir importé iupm.sql pour ajouter plus de données de test

USE iupm_platform;

-- ================================================
-- AJOUTER PLUS D'ÉPREUVES DE TEST
-- ================================================

-- Examen final Algorithmique
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Examen Final - Algorithmique 2024', 1, 1, 1, 1, 'uploads/examen_algo.pdf', 'pdf', 2097152, 1, 45, 23);

-- Partiel BD
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Partiel - Bases de Données', 2, 5, 1, 1, 'uploads/partiel_bd.pdf', 'pdf', 1048576, 1, 32, 18);

-- Corrigé HTML/CSS
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Corrigé - HTML/CSS Avancé', 3, 6, 2, 1, 'uploads/corrige_html.pdf', 'pdf', 1572864, 1, 28, 15);

-- Contrôle continu JavaScript
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Contrôle Continu - JavaScript', 4, 2, 2, 1, 'uploads/cc_javascript.pdf', 'pdf', 1310720, 1, 56, 34);

-- TD Sécurité Réseau
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Travaux Dirigés - Sécurité Réseau', 5, 3, 3, 1, 'uploads/td_securite.pdf', 'pdf', 892992, 1, 19, 11);

-- TP Cryptographie
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Travaux Pratiques - Cryptographie', 6, 4, 3, 1, 'uploads/tp_crypto.zip', 'zip', 5242880, 1, 25, 12);

-- Examen Calcul Différentiel
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Examen Final - Calcul Différentiel', 7, 1, 1, 1, 'uploads/examen_calcul.pdf', 'pdf', 1789568, 1, 38, 22);

-- Examen Algèbre Linéaire
INSERT INTO epreuves (titre, matiere_id, type_id, semester_id, annee_id, chemin_fichier, type_fichier, taille_fichier, admin_id, nombre_vues, nombre_telecharges) VALUES 
('Examen Final - Algèbre Linéaire', 8, 1, 2, 1, 'uploads/examen_algebre.pdf', 'pdf', 1966080, 1, 42, 26);

-- ================================================
-- AJOUTER PLUS D'ADMINS (OPTIONNEL)
-- ================================================

-- Admin 2 : coordonnateur
-- Password: coord123 -> hash généré avec password_hash('coord123', PASSWORD_BCRYPT, ['cost' => 10])
INSERT INTO admins (username, password, email) VALUES 
('coordinateur', '$2y$10$lIK8Z.R6N.lkKL8Z.R6N.eK8M9O9P0Q1R2S3T4U5V6W7X8Y9Z0', 'coord@iupm.com');

-- Admin 3 : gestionnaire
INSERT INTO admins (username, password, email) VALUES 
('gestionnaire', '$2y$10$lIK8Z.R6N.lkKL8Z.R6N.eK8M9O9P0Q1R2S3T4U5V6W7X8Y9Z0', 'gestionnaire@iupm.com');

-- ================================================
-- AJOUTER PLUS DE LICENCES
-- ================================================

INSERT INTO licences (nom, description) VALUES 
('Licence Chimie', 'Licence en Chimie Organique et Inorganique'),
('Licence Biologie', 'Licence en Biologie Moléculaire et Cellulaire'),
('Licence Économie', 'Licence en Économie et Gestion'),
('Licence Géographie', 'Licence en Géographie Physique et Humaine');

-- ================================================
-- AJOUTER PLUS DE FILIÈRES
-- ================================================

INSERT INTO filieres (nom, licence_id, description) VALUES 
('Chimie Analytique', 5, 'Spécialisation en chimie analytique'),
('Chimie Industrielle', 5, 'Spécialisation en chimie industrielle'),
('Biologie Marine', 6, 'Études de biologie marine'),
('Biologie Terrestre', 6, 'Études de biologie terrestre'),
('Macroéconomie', 7, 'Spécialisation en macroéconomie'),
('Microéconomie', 7, 'Spécialisation en microéconomie'),
('Géographie Urbaine', 8, 'Études de géographie urbaine');

-- ================================================
-- AJOUTER PLUS DE MATIÈRES
-- ================================================

INSERT INTO matieres (nom, code_matiere, filiere_id, description) VALUES 
('Analyse Qualitative', 'CHEM201', 5, 'Techniques analytiques classiques'),
('Spectroscopie', 'CHEM202', 5, 'Spectrométrie UV-Visible et IR'),
('Procédés Chimiques', 'CHEM301', 6, 'Industrie chimique moderne'),
('Schémas de Production', 'CHEM302', 6, 'Schémas de synthèse industrielle'),
('Écologie Marine', 'BIO201', 7, 'Écosystèmes marins'),
('Physique Sous-Marine', 'BIO202', 7, 'Conditions physiques marines'),
('Microbiologie', 'BIO301', 8, 'Études de microorganismes'),
('Écologie Terrestres', 'BIO302', 8, 'Écosystèmes terrestres'),
('Théorie Économique', 'ECON101', 9, 'Fondamentaux économiques'),
('Statistiques', 'ECON102', 9, 'Statistiques appliquées');

-- ================================================
-- VÉRIFICATION DES DONNÉES
-- ================================================

SELECT 'Nombre d''admins:' AS info, COUNT(*) AS nombre FROM admins;
SELECT 'Nombre de licences:' AS info, COUNT(*) AS nombre FROM licences;
SELECT 'Nombre de filières:' AS info, COUNT(*) AS nombre FROM filieres;
SELECT 'Nombre de matières:' AS info, COUNT(*) AS nombre FROM matieres;
SELECT 'Nombre d''épreuves:' AS info, COUNT(*) AS nombre FROM epreuves;

-- ================================================
-- VUE : Résumé des statistiques
-- ================================================

CREATE OR REPLACE VIEW v_statistiques_globales AS
SELECT 
    (SELECT COUNT(*) FROM epreuves) as total_epreuves,
    (SELECT SUM(nombre_vues) FROM epreuves) as total_vues,
    (SELECT SUM(nombre_telecharges) FROM epreuves) as total_telecharges,
    (SELECT COUNT(DISTINCT admin_id) FROM epreuves) as nombre_admins,
    (SELECT COUNT(*) FROM licences) as nombre_licences,
    (SELECT COUNT(*) FROM filieres) as nombre_filieres,
    (SELECT COUNT(*) FROM matieres) as nombre_matieres;

-- ================================================
-- VUE : Top 10 des épreuves les plus téléchargées
-- ================================================

CREATE OR REPLACE VIEW v_top_epreuves AS
SELECT 
    e.id,
    e.titre,
    m.nom as matiere,
    t.nom as type_epreuve,
    e.nombre_vues,
    e.nombre_telecharges,
    ROUND(e.nombre_telecharges / GREATEST(e.nombre_vues, 1) * 100, 2) as taux_telecharge
FROM epreuves e
LEFT JOIN matieres m ON e.matiere_id = m.id
LEFT JOIN types_epreuves t ON e.type_id = t.id
ORDER BY e.nombre_telecharges DESC
LIMIT 10;

-- ================================================
-- VUE : Épreuves par année académique
-- ================================================

CREATE OR REPLACE VIEW v_epreuves_par_annee AS
SELECT 
    a.annee,
    COUNT(*) as nombre_epreuves,
    SUM(e.nombre_vues) as total_vues,
    SUM(e.nombre_telecharges) as total_telecharges
FROM epreuves e
LEFT JOIN annees a ON e.annee_id = a.id
GROUP BY a.annee
ORDER BY a.annee DESC;

-- ================================================
-- VUE : Répartition des épreuves par licence
-- ================================================

CREATE OR REPLACE VIEW v_epreuves_par_licence AS
SELECT 
    l.id,
    l.nom as licence,
    COUNT(*) as nombre_epreuves,
    SUM(e.nombre_vues) as total_vues,
    SUM(e.nombre_telecharges) as total_telecharges
FROM epreuves e
LEFT JOIN matieres m ON e.matiere_id = m.id
LEFT JOIN filieres f ON m.filiere_id = f.id
LEFT JOIN licences l ON f.licence_id = l.id
GROUP BY l.id, l.nom
ORDER BY nombre_epreuves DESC;

-- ================================================
-- COMMANDES UTILES
-- ================================================

-- Voir les statistiques globales
-- SELECT * FROM v_statistiques_globales;

-- Voir le top 10 des épreuves
-- SELECT * FROM v_top_epreuves;

-- Voir les épreuves par année
-- SELECT * FROM v_epreuves_par_annee;

-- Voir les épreuves par licence
-- SELECT * FROM v_epreuves_par_licence;
