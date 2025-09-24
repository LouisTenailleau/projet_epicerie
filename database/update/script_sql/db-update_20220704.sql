-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

ALTER TABLE familles ADD is_allowed_sol BOOLEAN NOT NULL DEFAULT FALSE AFTER contact_date;

-- Fin transaction (tout ou rien)
COMMIT;
