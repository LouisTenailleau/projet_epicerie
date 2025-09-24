
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE `epicerie_visites`
  DROP `vente_finie`,
  DROP `is_started`,
  DROP `is_paid`;

ALTER TABLE `epicerie_visites` ADD `etat` INT(1) UNSIGNED NOT NULL DEFAULT '0';

-- Fin transaction (tout ou rien)
COMMIT;