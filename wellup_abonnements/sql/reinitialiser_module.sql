-- À exécuter UNIQUEMENT si vous avez déjà importé une ancienne version du module (supprime ses données de test).
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS paiements, abonnements, offres, comptes_reception, sandbox_transactions;
SET FOREIGN_KEY_CHECKS = 1;
