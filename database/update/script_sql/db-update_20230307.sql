USE _database_;

-- Debut transaction (tout ou rien)

START TRANSACTION;

-- Add new field to allow chq ca
ALTER TABLE familles ADD is_allowed_chqca BOOLEAN NOT NULL DEFAULT FALSE AFTER is_allowed_sol;

-- par defaut, toutes les familles existantes sont autorisees (seules les nouvelles ne le seront pas)
UPDATE familles set is_allowed_chqca = 1;


-- Fin transaction (tout ou rien)
COMMIT;
