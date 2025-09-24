

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
start transaction;

USE _database_;

--SET BOOLEAN a vu_cisp
ALTER TABLE `familles` DROP `vu_cisp`;
ALTER TABLE `familles` ADD `vu_cisp` BOOLEAN NOT NULL DEFAULT FALSE AFTER `ville`;

ALTER TABLE `contrats` DROP `frais`;
ALTER TABLE `contrats` ADD `frais` INT(4) NULL DEFAULT NULL AFTER `horaire_id`;

--Ajout d'un contrat temporaire
ALTER TABLE `contrats` ADD `temporaire` BOOLEAN NOT NULL DEFAULT FALSE AFTER `modified`;
-- fin transaction, on commit tout ou rien
commit;
