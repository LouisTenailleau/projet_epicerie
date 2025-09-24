
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;
ALTER TABLE `epicerie_visites` DROP `espece`;
ALTER TABLE `epicerie_visites` ADD `total_colis` DECIMAL(5,2) DEFAULT '0.00' AFTER `total_achats`;
ALTER TABLE `epicerie_visites` ADD `cb` DECIMAL(5,2) NULL DEFAULT '0.00';
ALTER TABLE `epicerie_visites` ADD `especes` DECIMAL(5,2) NULL DEFAULT '0.00' AFTER `cb`;
ALTER TABLE `epicerie_visites` ADD `chq_ca` DECIMAL(5,2) NULL DEFAULT '0.00' AFTER `especes`;
ALTER TABLE `epicerie_visites` ADD `sole` DECIMAL(5,2) NULL DEFAULT '0.00' AFTER `chq_ca`;

-- Fin transaction (tout ou rien)
COMMIT;
