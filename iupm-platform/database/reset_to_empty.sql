-- Supprimer toutes les données de test pour un site neuf
DELETE FROM statistiques_telechargements;
DELETE FROM epreuves;
DELETE FROM matieres;
DELETE FROM filieres;
DELETE FROM licences;
DELETE FROM annees;
DELETE FROM semestres;
DELETE FROM types_epreuves;

-- Réinitialiser les auto_increment
ALTER TABLE epreuves AUTO_INCREMENT = 1;
ALTER TABLE matieres AUTO_INCREMENT = 1;
ALTER TABLE filieres AUTO_INCREMENT = 1;
ALTER TABLE licences AUTO_INCREMENT = 1;
ALTER TABLE annees AUTO_INCREMENT = 1;
ALTER TABLE semestres AUTO_INCREMENT = 1;
ALTER TABLE types_epreuves AUTO_INCREMENT = 1;

-- Insérer juste les types d'épreuves (nécessaire pour le formulaire)
INSERT INTO types_epreuves (nom, description) VALUES 
('Examen', 'Examen final'),
('Contrôle Continu', 'Contrôle continu'),
('TD', 'Travaux Dirigés'),
('TP', 'Travaux Pratiques'),
('Partiel', 'Examen partiel'),
('Correction', 'Corrigé type');

-- Insérer juste 3 semestres de base
INSERT INTO semestres (numero, nom) VALUES 
(1, 'Semestre 1'),
(2, 'Semestre 2'),
(3, 'Semestre 3');

-- Insérer les licences et filières de base (les matières seront saisies par l'admin)
INSERT INTO licences (nom, description) VALUES 
('Métiers d\'enseignement', 'Formations pour les métiers de l\'enseignement (BAPES)'),
('Informatique', 'Licences et licences professionnelles en informatique'),
('Science de Gestion', 'Licences professionnelles en gestion, finance et management');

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

SELECT COUNT(*) as types_epreuves FROM types_epreuves;
SELECT COUNT(*) as semestres FROM semestres;
SELECT COUNT(*) as licences FROM licences;
SELECT COUNT(*) as matieres FROM matieres;
SELECT COUNT(*) as epreuves FROM epreuves;
