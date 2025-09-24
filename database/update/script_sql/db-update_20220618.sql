-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites` ADD `date_report` DATE NULL DEFAULT NULL AFTER `etat`;

ALTER TABLE `epicerie_visites` ADD CONSTRAINT `visites_epicerie_FK_5` FOREIGN KEY (`date_report`) REFERENCES `planning_permanences`(`date`) ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Fin transaction (tout ou rien)
COMMIT;