

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
start transaction;

USE _database_;
-- USE epicerie;

--
-- Table structure for table roles
--
ALTER TABLE roles 
  add description text;

--
-- Dumping data for table roles
--
LOCK TABLES roles WRITE;
/*!40000 ALTER TABLE roles DISABLE KEYS */;
INSERT ignore INTO roles VALUES (1,'Administrateur',NULL),(2,'Responsable équipe',NULL),(3,'Responsable Bénéficiaires',NULL),(4,'Président',NULL),(5,'Trésorier',NULL),(6,'Secrétaire',NULL),(7,'Vendeur',NULL),(8,'Préparateur',NULL),(9,'Caissier',NULL),(10,'Accueil',NULL),(11,'CISP',NULL),(12,'Magasinier',NULL);
/*!40000 ALTER TABLE roles ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table equipes
--
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE equipes (
  id int unsigned NOT NULL AUTO_INCREMENT,
  nom varchar(50) NOT NULL,
  description text,
  PRIMARY KEY (id),
  UNIQUE KEY nom (nom)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table equipes
--
LOCK TABLES equipes WRITE;
/*!40000 ALTER TABLE equipes DISABLE KEYS */;
INSERT INTO equipes VALUES (1,'Gouvernance',NULL),(2,'Achats',NULL),(3,'Logistique',NULL),(4,'Intégration',NULL),(5,'Insertion Accueil',NULL),(6,'Insertion Écoute',NULL),(7,'Resto-Rue Cuisine',NULL),(8,'Resto-Rue Distribution',NULL),(9,'Solidaribus Maraude',NULL),(10,'Solidaribus Logistique',NULL),(11,'Épicerie Graine2Vie',NULL),(12,'Chorale KoKeLiKo',NULL);
/*!40000 ALTER TABLE equipes ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table utilisateurs
--
alter TABLE utilisateurs add
  equipe_id int unsigned DEFAULT NULL;
alter TABLE utilisateurs add
  KEY utilisateurs_ibfk_2_idx (equipe_id);
alter TABLE utilisateurs add
  CONSTRAINT utilisateurs_ibfk_2 FOREIGN KEY (equipe_id) REFERENCES equipes (id);


--
-- Table structure for table planning_permanences
--
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE planning_permanences (
  date date NOT NULL,
  permanence_id int unsigned DEFAULT NULL,
  PRIMARY KEY (date),
  UNIQUE KEY date_UNIQUE (date),
  KEY planning_permanences_FK_1_idx (permanence_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table planning_permanences
--
LOCK TABLES planning_permanences WRITE;
/*!40000 ALTER TABLE planning_permanences DISABLE KEYS */;
INSERT INTO planning_permanences VALUES ('2021-01-08',3),('2021-01-22',3),('2021-01-12',2),('2021-01-26',2),('2021-01-05',1),('2021-01-19',1),('2021-01-15',4),('2021-01-29',4);
/*!40000 ALTER TABLE planning_permanences ENABLE KEYS */;
UNLOCK TABLES;



-- fin transaction, on commit tout ou rien
commit;
