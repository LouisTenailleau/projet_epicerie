START TRANSACTION;

USE _database_;

ALTER TABLE `achat_lignes` CHANGE `autre_montant` `autre_montant` DECIMAL(4,2) UNSIGNED NULL DEFAULT NULL;

COMMIT;