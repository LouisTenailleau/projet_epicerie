

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;
-- USE epicerie;

ALTER TABLE `roles` ADD `equipe_id` INT(10) UNSIGNED NULL AFTER `nom`;
ALTER TABLE `roles` ADD CONSTRAINT `FK_role_idEquipe` FOREIGN KEY (`equipe_id`) REFERENCES `equipes`(`id`);

DELETE FROM `roles` WHERE `roles`.`nom` = 'Responsable équipe';
INSERT INTO `roles` (nom,equipe_id) VALUES ('Responsable logisitique',3),
                            ('Responsable Resto-Rue Distribution',8),
                            ('Responsable Resto-Rue Cuisine',7),
                            ('Responsable Solidaribus',9),
                            ('Responsable Kokeliko',12),
                            ('Responsable Café-Logos',13);
UPDATE `roles` SET `equipe_id` = '1' WHERE `roles`.`nom` = 'Responsable Bénéficiaires';

-- fin transaction, on commit tout ou rien
COMMIT;
