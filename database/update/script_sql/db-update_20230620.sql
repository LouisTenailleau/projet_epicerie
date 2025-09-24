USE _database_;

-- NB1 : 
-- Pour éxécuter cette requete : 
-- cd database/update/
-- ./db-update.sh script_sql/nom-de-ce-script.sql

-- NB2 : 
-- APRÈS EXÉCUTION DE CETTE REQUETE,
-- IL EST PRÉFÉRABLE DE VIDER LE CACHE DE CAKEPHP
-- POUR QUE CETTE MODIF STRUCTURELLE SOIT PRISE EN COMPTE : 
-- rm tmp/cache/models/myapp_cake_model_default_*
-- OU BIEN ENCORE : 
-- bin/cake cache clear_all

-- Debut transaction (tout ou rien)
START TRANSACTION;

-- Ajout champ pour contrat suspendu
ALTER TABLE familles ADD is_contrat_suspendu BOOLEAN NOT NULL DEFAULT FALSE AFTER nb_absences;

-- Fin transaction (tout ou rien)
COMMIT;
