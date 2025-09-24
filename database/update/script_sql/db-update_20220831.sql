-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;


-- Add new fields in table familles for CISP/AS management
ALTER TABLE utilisateurs  ADD is_membre BOOLEAN NOT NULL DEFAULT FALSE  AFTER can_connect;
ALTER TABLE utilisateurs  ADD is_benevole BOOLEAN NOT NULL DEFAULT FALSE  AFTER is_membre;
ALTER TABLE utilisateurs  ADD cotisation_paid_date DATE NULL DEFAULT NULL  AFTER is_benevole;

-- Fin transaction (tout ou rien)
COMMIT;
