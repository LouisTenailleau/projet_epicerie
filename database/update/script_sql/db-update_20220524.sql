
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

INSERT INTO `liens` (`id`, `nom`) VALUES (NULL, 'hébergeur');

-- Fin transaction (tout ou rien)
COMMIT;
