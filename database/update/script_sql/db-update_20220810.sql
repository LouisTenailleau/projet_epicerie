-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;


-- Add new fields in table familles for CISP/AS management
ALTER TABLE `familles`  ADD `voir_cispas` BOOLEAN NOT NULL DEFAULT FALSE  AFTER `oriente_par`;
ALTER TABLE `familles` CHANGE `vu_cisp` `rdv_cispas1` DATE NULL DEFAULT NULL;
ALTER TABLE `familles`  ADD `rdv_cispas2` DATE NULL DEFAULT NULL  AFTER `rdv_cispas1`;


-- Fin transaction (tout ou rien)
COMMIT;
