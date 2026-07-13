-- ===================================================
-- Base de données : kalasa_kani
-- Application de gestion de classe
-- ===================================================

CREATE DATABASE IF NOT EXISTS kalasa_kani CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kalasa_kani;

-- ---------------------------------------------------
-- Table : utilisateurs (les enseignants qui se connectent)
-- ---------------------------------------------------
CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    fonction VARCHAR(100) DEFAULT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------
-- Table : eleves
-- ---------------------------------------------------
CREATE TABLE eleves (
    id_eleve INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    postnom VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    sexe ENUM('M', 'F') NOT NULL,
    classe VARCHAR(50) DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------
-- Table : cours (les cours dispensés par l'enseignant)
-- ---------------------------------------------------
CREATE TABLE cours (
    id_cours INT AUTO_INCREMENT PRIMARY KEY,
    nom_cours VARCHAR(100) NOT NULL
);

-- ---------------------------------------------------
-- Table : cotations (points obtenus par élève, par cours, par semestre)
-- ---------------------------------------------------
CREATE TABLE cotations (
    id_cotation INT AUTO_INCREMENT PRIMARY KEY,
    id_eleve INT NOT NULL,
    id_cours INT NOT NULL,
    type ENUM('interrogation', 'examen') NOT NULL,
    semestre VARCHAR(20) NOT NULL,
    point DECIMAL(5,2) NOT NULL,
    date_cotation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_eleve) REFERENCES eleves(id_eleve) ON DELETE CASCADE,
    FOREIGN KEY (id_cours) REFERENCES cours(id_cours) ON DELETE CASCADE
);

-- ---------------------------------------------------
-- Table : presences (pour les statistiques de retard/ponctualité)
-- ---------------------------------------------------
CREATE TABLE presences (
    id_presence INT AUTO_INCREMENT PRIMARY KEY,
    id_eleve INT NOT NULL,
    date_presence DATE NOT NULL,
    statut ENUM('present', 'retard', 'absent') NOT NULL,
    FOREIGN KEY (id_eleve) REFERENCES eleves(id_eleve) ON DELETE CASCADE
);

-- ===================================================
-- Données de test
-- ===================================================

-- Utilisateur de test : nom_utilisateur = jeanpierre / mot de passe = kalasa2026
-- (le hash ci-dessous correspond à "kalasa2026")
INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe, nom_complet, fonction) VALUES
('jeanpierre', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jean-Pierre', 'Prof. Mathématiques');

INSERT INTO eleves (nom, postnom, age, sexe, classe, photo) VALUES
('Diop', 'Fatou', 14, 'F', '5ème A', NULL),
('Kapinga', 'Marcelle', 13, 'M', '5ème A', NULL),
('Toure', 'Amina', 15, 'F', '5ème A', NULL),
('Banza', 'Jean-Luc', 14, 'M', '5ème A', NULL);

INSERT INTO cours (nom_cours) VALUES
('Mathématiques'),
('Français'),
('Sciences');
