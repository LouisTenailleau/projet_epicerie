START TRANSACTION;

USE _database_;

--
-- Modif champs date de la table utilisateurs (benevoles)
--

ALTER TABLE `utilisateurs` CHANGE `date_entree` `date_entree` DATE NULL DEFAULT NULL;
ALTER TABLE `utilisateurs` CHANGE `date_sortie` `date_sortie` DATE NULL DEFAULT NULL;


-- fin transaction, on commit tout ou rien
COMMIT;