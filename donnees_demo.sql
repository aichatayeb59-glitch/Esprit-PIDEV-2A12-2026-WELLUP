-- donnees_demo.sql : humeurs récentes pour montrer les métiers avancés pendant la présentation.
-- FACULTATIF : à importer dans phpMyAdmin après database.sql. N'efface rien, ajoute seulement des lignes
-- (l'importer deux fois les ajoute deux fois). Les dates sont calculées à partir d'aujourd'hui.
-- Résultat attendu sur une base neuve : semaine précédente bonne, semaine actuelle stressée => baisse + alerte.
SET NAMES utf8mb4;
USE bien_etre_mental;
INSERT INTO humeur (emotion, date_humeur, niveau_stress) VALUES
('Joie', CURDATE() - INTERVAL 12 DAY, 2),
('Calme', CURDATE() - INTERVAL 10 DAY, 3),
('Joie', CURDATE() - INTERVAL 8 DAY, 1),
('Calme', CURDATE() - INTERVAL 5 DAY, 4),
('Fatigue', CURDATE() - INTERVAL 3 DAY, 6),
('Anxiété', CURDATE() - INTERVAL 2 DAY, 8),
('Colère', CURDATE() - INTERVAL 1 DAY, 9),
('Anxiété', CURDATE(), 8);
