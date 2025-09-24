

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `utilisateurs` 
DROP FOREIGN KEY `utilisateurs_ibfk_2`;

ALTER TABLE `utilisateurs` 
DROP `equipe_id`;

-- fin transaction, on commit tout ou rien
COMMIT;
