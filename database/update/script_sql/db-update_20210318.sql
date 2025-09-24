
USE _database_;
-- USE epicerie;

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
start transaction;


-- utile surtout pour la contrainte contrats_ibfk_5
set foreign_key_checks=0;



-- Suppression anciennes tables
drop table if exists contact_donnees;


-- Table contrats
ALTER TABLE contrats 
  CHANGE date_debut date_debut date NOT NULL,
  add planning_permanence_date date DEFAULT NULL COMMENT 'Changement exceptionnel de jour de permanence suite a une absence justifiee',
  add changement_horaire_id int unsigned DEFAULT NULL COMMENT 'Changement exceptionnel de creneau horaire pour le meme jour';
ALTER TABLE contrats 
  add KEY contrats_ibfk_5 (planning_permanence_date);
ALTER TABLE contrats 
  add CONSTRAINT contrats_ibfk_5 FOREIGN KEY (planning_permanence_date) REFERENCES planning_permanences (date);



-- Table epicerie_visites
/*!40000 ALTER TABLE epicerie_visites DISABLE KEYS */;

alter TABLE epicerie_visites
  change date planning_permanence_date date NOT NULL,  
  change poids_sec poids_sec decimal(4,2) DEFAULT '0.00',
  change poids_frais poids_frais decimal(4,2) DEFAULT '0.00',
  change lait lait decimal(4,2) DEFAULT '0.00';
  
--  PRIMARY KEY (contrat_id,planning_permanence_date),
-- au lieu de
--  PRIMARY KEY (contrat_id,date),

-- delete from epicerie_visites;

alter TABLE epicerie_visites
  add KEY visites_epicerie_FK_3_idx (planning_permanence_date);
alter TABLE epicerie_visites
  add CONSTRAINT visites_epicerie_FK_3 FOREIGN KEY (planning_permanence_date) REFERENCES planning_permanences (date);

/*!40000 ALTER TABLE epicerie_visites ENABLE KEYS */;




--
-- Dumping data for table horaires
--

-- LOCK TABLES horaires WRITE;
/*!40000 ALTER TABLE horaires DISABLE KEYS */;
-- INSERT INTO horaires VALUES 
-- (1,'14:00:00','15:00:00'),(2,'15:00:00','16:00:00'),(3,'16:00:00','17:00:00'),(4,'10:00:00','11:00:00'),(5,'11:00:00','12:00:00');
/*!40000 ALTER TABLE horaires ENABLE KEYS */;
-- UNLOCK TABLES;




alter TABLE planning_permanences
  add CONSTRAINT planning_permanences_FK_1 FOREIGN KEY (permanence_id) REFERENCES permanences (id);
 

-- INSERT INTO planning_permanences VALUES 
-- ('2021-01-05',1),
-- ('2021-01-08',3),
-- ('2021-01-12',2),
-- ('2021-01-15',4),
-- ('2021-01-19',1),
-- ('2021-01-22',3),
-- ('2021-01-26',2),
-- ('2021-01-29',4);

  
  
  
set foreign_key_checks=1;




-- fin transaction, on commit tout ou rien
commit;
