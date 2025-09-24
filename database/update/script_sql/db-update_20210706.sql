
USE _database_;
-- USE epicerie;


-- Inutile, mais on sait jamais
-- force MySQL not to commit changes automatically !!
SET autocommit = 0;


-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
START TRANSACTION;


-- utile surtout pour la contrainte contrats_ibfk_5
set foreign_key_checks=0;



-- Table epicerie_visites
/*!40000 ALTER TABLE epicerie_visites DISABLE KEYS */;

alter TABLE epicerie_visites
  add espece tinyint NOT NULL DEFAULT 1,
  add transaction_id int unsigned NOT NULL;
alter TABLE epicerie_visites 
  add KEY `visites_epicerie_FK_4_idx` (`transaction_id`);
alter TABLE epicerie_visites 
  add CONSTRAINT `visites_epicerie_FK_4` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`);
      

-- Table utilisateurs
/*!40000 ALTER TABLE utilisateurs DISABLE KEYS */;

alter TABLE utilisateurs
  add telephone varchar(15) DEFAULT NULL,
  add adresse varchar(150) DEFAULT NULL,
  add date_entree datetime DEFAULT NULL,
  add date_sortie datetime DEFAULT NULL,
  add observation text default null;

-- Tables contrats et familles

alter TABLE contrats
  add observation text default null;

alter TABLE familles
  add vu_cisp tinyint DEFAULT NULL,
  add observation text default null;

-- Insertion famille_id=0 et contrat_id=0 pour etudiants (collectif)
INSERT INTO `contrats` VALUES (0,'2021-01-01',NULL,NULL,NULL,0,1,2,3,NULL,NULL,NULL,NULL);
INSERT INTO `familles` VALUES (0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'COLLECTIF');



set foreign_key_checks=1;


-- Si erreurs, faire :
-- ROLLBACK;


-- fin transaction, on commit tout ou rien
COMMIT;
