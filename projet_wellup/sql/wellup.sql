-- WELLUP : Base de données unifiée (Utilisateurs, Activités Physiques & Conseils)
CREATE DATABASE IF NOT EXISTS wellup CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wellup;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(60)  NOT NULL,
    prenom        VARCHAR(60)  NOT NULL,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activites (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    type_activite VARCHAR(80)  NOT NULL,
    duree_minutes INT UNSIGNED NOT NULL,
    intensite     ENUM('Faible','Modérée','Élevée') NOT NULL DEFAULT 'Modérée',
    calories      INT UNSIGNED NOT NULL DEFAULT 0,
    date_seance   DATE         NOT NULL,
    notes         TEXT         NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_activites_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS conseils (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre      VARCHAR(150) NOT NULL,
    categorie  ENUM('Nutrition','Hydratation','Sommeil','Sport','Stress','Mental') NOT NULL,
    contenu    TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO conseils (titre, categorie, contenu) VALUES
('Mangez cinq fruits et légumes par jour', 'Nutrition', 'Variez les couleurs dans votre assiette pour faire le plein de vitamines et de fibres.'),
('Buvez 1,5 L d\'eau par jour', 'Hydratation', 'Gardez une bouteille à portée de main et buvez régulièrement, même sans soif.'),
('Gardez des horaires de coucher réguliers', 'Sommeil', 'Couchez-vous et levez-vous à heures fixes pour améliorer la qualité de votre sommeil.'),
('30 minutes de marche rapide', 'Sport', 'Une activité modérée quotidienne protège le cœur et améliore l\'humeur.'),
('Pratiquez la respiration profonde', 'Stress', 'Inspirez 4 secondes, retenez 4 secondes, expirez 6 secondes. Répétez cinq fois.'),
('Notez trois choses positives chaque soir', 'Mental', 'Ce petit rituel de gratitude aide à relativiser et à booster le moral.');
