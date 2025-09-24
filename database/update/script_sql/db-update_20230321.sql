USE _database_;

-- Debut transaction (tout ou rien)

START TRANSACTION;

-- Modification des lignes impactées par le bug
UPDATE personnes
SET sexe = 'H'
WHERE sexe = 'M';

-- Fin transaction (tout ou rien)
COMMIT;
