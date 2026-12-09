-- Module 08 — Abonnements & paiements D17 manuels (base : wellup)
-- Aucune donnée de carte n'est stockée.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS offres (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  prix DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  devise CHAR(3) NOT NULL DEFAULT 'TND',
  duree_jours INT UNSIGNED NOT NULL,
  avantages TEXT NOT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Comptes D17 qui peuvent recevoir l'argent. Un seul est "actif" : celui choisi par l'admin.
CREATE TABLE IF NOT EXISTS comptes_reception (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(80) NOT NULL,
  titulaire VARCHAR(120) NOT NULL,
  numero_d17 VARCHAR(20) NOT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS abonnements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  offre_id INT UNSIGNED NOT NULL,
  statut ENUM('en_attente','actif','annulation_demandee','expire','echoue') NOT NULL DEFAULT 'en_attente',
  date_debut DATETIME NULL,
  date_fin DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ab_user (user_id),
  CONSTRAINT fk_ab_offre FOREIGN KEY (offre_id) REFERENCES offres(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS paiements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  abonnement_id INT UNSIGNED NOT NULL,
  offre_id INT UNSIGNED NOT NULL,
  compte_id INT UNSIGNED NULL,
  montant DECIMAL(10,2) NOT NULL,
  devise CHAR(3) NOT NULL,
  statut ENUM('en_attente','reussi','echoue') NOT NULL DEFAULT 'en_attente',
  reference VARCHAR(40) NOT NULL UNIQUE,
  ref_d17 VARCHAR(40) NULL UNIQUE,
  expediteur VARCHAR(20) NULL,
  declared_at DATETIME NULL,
  motif_rejet VARCHAR(255) NULL,
  confirmed_by INT UNSIGNED NULL,
  verified_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pa_user (user_id),
  CONSTRAINT fk_pa_ab FOREIGN KEY (abonnement_id) REFERENCES abonnements(id),
  CONSTRAINT fk_pa_compte FOREIGN KEY (compte_id) REFERENCES comptes_reception(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO offres (nom, description, prix, devise, duree_jours, avantages) VALUES
('Free', 'Pour découvrir WELLUP', 0.00, 'TND', 365, 'Accès aux contenus de base\nSuivi bien-être limité'),
('Premium mensuel', 'Toutes les fonctionnalités, mois par mois', 19.00, 'TND', 30, 'Accès à tous les contenus\nSuivi bien-être complet\nSupport prioritaire'),
('Premium annuel', 'Le meilleur prix sur 12 mois', 190.00, 'TND', 365, 'Accès à tous les contenus\nSuivi bien-être complet\nSupport prioritaire\n2 mois offerts');
