-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE familles ADD sol_solde_init TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'nb sols solde initial - arriéré' AFTER is_allowed_sol;
ALTER TABLE familles ADD chq_ca_solde_init TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'nb chq CA solde initial - arriéré' AFTER sol_solde_init;


-- Fin transaction (tout ou rien)
COMMIT;
