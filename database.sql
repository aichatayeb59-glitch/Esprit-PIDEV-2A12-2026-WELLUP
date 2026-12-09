-- database.sql : base de données, deux tables liées et données fictives.
-- À importer dans phpMyAdmin (onglet "Importer"). Le réimporter remet les données à zéro.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS bien_etre_mental CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bien_etre_mental;
DROP TABLE IF EXISTS journal, humeur;

CREATE TABLE humeur (
    id_humeur INT AUTO_INCREMENT PRIMARY KEY,
    emotion VARCHAR(50) NOT NULL,
    date_humeur DATE NOT NULL,
    niveau_stress INT NOT NULL CHECK (niveau_stress BETWEEN 0 AND 10)
);

-- Clé étrangère : chaque journal appartient à une humeur. ON DELETE CASCADE : supprimer une humeur supprime ses journaux.
CREATE TABLE journal (
    id_journal INT AUTO_INCREMENT PRIMARY KEY,
    id_humeur INT NOT NULL,
    titre VARCHAR(100) NOT NULL,
    commentaire TEXT NOT NULL,
    date_journal DATE NOT NULL,
    FOREIGN KEY (id_humeur) REFERENCES humeur (id_humeur) ON DELETE CASCADE
);

INSERT INTO humeur (emotion, date_humeur, niveau_stress) VALUES
('Joie', '2026-11-24', 2), ('Anxiété', '2026-11-26', 8), ('Calme', '2026-11-28', 3), ('Fatigue', '2026-12-01', 6),
('Tristesse', '2026-12-03', 7), ('Joie', '2026-12-05', 1), ('Colère', '2026-12-06', 9), ('Calme', '2026-12-08', 2);

INSERT INTO journal (id_humeur, titre, commentaire, date_journal) VALUES
(1, 'Belle journée au parc', 'Promenade avec des amis, je me suis senti léger.', '2026-11-24'),
(2, 'Veille d''examen', 'Beaucoup de révisions, difficile de trouver le sommeil.', '2026-11-26'),
(4, 'Semaine chargée', 'Trop de cours et peu de repos cette semaine.', '2026-12-01'),
(6, 'Projet terminé', 'J''ai rendu mon projet à temps, quel soulagement !', '2026-12-05'),
(8, 'Séance de respiration', 'Dix minutes de respiration le matin m''ont apaisé.', '2026-12-08');
