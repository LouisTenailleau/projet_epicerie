
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites` CHANGE `transaction_id` `transaction_id` INT(10) UNSIGNED NULL;

ALTER TABLE `epicerie_visites` ADD `absences` INT(1) UNSIGNED NOT NULL AFTER `vente_finie`;

-- Fin transaction (tout ou rien)
COMMIT;
