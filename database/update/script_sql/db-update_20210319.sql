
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



-- Suppression anciennes tables
drop table if exists contact_donnees;



-- Table epicerie_visites
/*!40000 ALTER TABLE epicerie_visites DISABLE KEYS */;

-- OPTIONNEL
alter TABLE epicerie_visites
  add utilisateur_id int unsigned DEFAULT NULL;

alter TABLE epicerie_visites
  add KEY `visites_epicerie_FK_2` (`utilisateur_id`);

-- OPTIONNEL
alter TABLE epicerie_visites
  add CONSTRAINT visites_epicerie_FK_2 FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs (id);
/*!40000 ALTER TABLE epicerie_visites ENABLE KEYS */;
  

-- OPTIONNEL
alter TABLE `personnes`
  add `num_portable` varchar(15) DEFAULT NULL,
  add `adresse_mail` varchar(70) DEFAULT NULL;


-- Ajout vacances 2020-2021
INSERT INTO `planning_permanences` VALUES 
('2020-12-23',NULL),
('2020-12-24',NULL),
('2020-12-25',NULL),
('2020-12-26',NULL),
('2020-12-27',NULL),
('2020-12-28',NULL),
('2020-12-29',NULL),
('2020-12-30',NULL),
('2021-01-01',NULL),
('2021-01-02',NULL),
('2021-01-03',NULL),
('2021-01-04',NULL);


  
set foreign_key_checks=1;


-- Si erreurs, faire :
-- ROLLBACK;


-- fin transaction, on commit tout ou rien
COMMIT;
