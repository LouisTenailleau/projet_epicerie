-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites` ADD `etat_modified` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `modified`;

-- Fin transaction (tout ou rien)
COMMIT;
