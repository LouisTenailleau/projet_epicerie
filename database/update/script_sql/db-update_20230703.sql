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

-- Ajout champs pour contrat suspendu
ALTER TABLE familles ADD contrat_susp_date_deb DATE NULL DEFAULT NULL AFTER is_contrat_suspendu;
ALTER TABLE familles ADD contrat_susp_date_fin DATE NULL DEFAULT NULL AFTER contrat_susp_date_deb;
update familles set contrat_susp_date_deb = curdate() WHERE is_contrat_suspendu;
ALTER TABLE familles DROP is_contrat_suspendu;

-- Fin transaction (tout ou rien)
COMMIT;
