
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites` DROP `presence`;

ALTER TABLE `epicerie_visites` ADD `vente_finie` BOOLEAN NULL DEFAULT FALSE AFTER `transaction_id`;

-- Fin transaction (tout ou rien)
COMMIT;
