

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;


DROP TABLE IF EXISTS `logs`;
CREATE TABLE `epicerie`.`logs` ( 
  `id` INT(10) NOT NULL AUTO_INCREMENT, 
  `utilisateur_id` UNSIGNED INT(10) NOT NULL,
  `date` DATETIME NOT NULL , 
  `description` VARCHAR(200) NOT NULL ,
  PRIMARY KEY (`id`),
  CONSTRAINT `FK_utilisateur_id` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- fin transaction, on commit tout ou rien
COMMIT;
