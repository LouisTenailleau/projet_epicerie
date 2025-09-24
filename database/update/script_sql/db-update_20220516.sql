
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `permanences` ADD `couleur` VARCHAR(6) NOT NULL AFTER `nom`;
ALTER TABLE `permanences` DROP INDEX `nom_UNIQUE`;

UPDATE `permanences` SET `couleur` = 'jaune',`nom` = 'mardi' WHERE `permanences`.`id` = 1;
UPDATE `permanences` SET `couleur` = 'vert',`nom` = 'mardi' WHERE `permanences`.`id` = 2;
UPDATE `permanences` SET `couleur` = 'bleu',`nom` = 'vendredi' WHERE `permanences`.`id` = 3;
UPDATE `permanences` SET `couleur` = 'rose',`nom` = 'vendredi' WHERE `permanences`.`id` = 4;
UPDATE `permanences` SET `couleur` = 'orange',`nom` = 'samedi' WHERE `permanences`.`id` = 5;
UPDATE `permanences` SET `couleur` = 'violet',`nom` = 'samedi' WHERE `permanences`.`id` = 6;

-- Fin transaction (tout ou rien)
COMMIT;
