

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

-- USE epicerie;
INSERT INTO `equipes` (`id`, `nom`, `description`) VALUES (13, 'Café-Logos', NULL);

ALTER TABLE `utilisateurs` ADD `can_connect` BOOLEAN NOT NULL DEFAULT FALSE;

-- fin transaction, on commit tout ou rien
COMMIT;
