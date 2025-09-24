
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites` ADD `is_paid` BOOLEAN NOT NULL DEFAULT FALSE AFTER `modified`;

-- Fin transaction (tout ou rien)
COMMIT;