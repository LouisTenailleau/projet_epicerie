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

-- Ajout champs situation_fam et situation_pro

CREATE TABLE situationfams (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  nom varchar(20) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE situationpros (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  nom varchar(20) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO situationfams (nom) VALUES 
                    ('Célibataire'),
                    ('Concubin(e)'),
                    ('Divorcé(e)'),
                    ('Marié(e)'),
                    ('Monoparent(e)'),
                    ('Pacsé(e)'),
                    ('Veuf(ve)'),

INSERT INTO situationpros (nom) VALUES 
                    ('Étudiant(e)'),
                    ('Salarié(e)'),
                    ('Chômage'),
                    ('Maladie ou Handicap');

ALTER TABLE personnes
  ADD situationfam_id int(10) UNSIGNED NULL default NULL after lien_id,
  ADD CONSTRAINT situationfams_fk FOREIGN KEY (situationfam_id) REFERENCES situationfams (id),
  ADD KEY situationfams_fk_idx (situationfam_id);

ALTER TABLE personnes
  ADD situationpro_id int(10) UNSIGNED NULL default NULL after situationfam_id,
  ADD CONSTRAINT situationpros_fk FOREIGN KEY (situationpro_id) REFERENCES situationpros (id),
  ADD KEY situationpros_fk_idx (situationpro_id);

ALTER TABLE situationfams ADD short CHAR(1) AFTER id, 
  ADD UNIQUE idx_situationfams_short (short);

ALTER TABLE situationpros ADD short CHAR(1) AFTER id, 
  ADD UNIQUE idx_situationpros_short (short);  

-- Fin transaction (tout ou rien)
COMMIT;
