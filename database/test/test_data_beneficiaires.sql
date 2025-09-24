use epicerie;





-- ******************************************************************
-- II - BENEFICIAIRES de l'association (destinataires des services)
-- ******************************************************************

start transaction;

delete from epicerie_visites;
delete from contrats;
delete from personnes;
delete from familles;


--
-- Table `familles`
--

LOCK TABLES `familles` WRITE;
/*!40000 ALTER TABLE `familles` DISABLE KEYS */;
INSERT INTO `familles` (id,adresse,complement_adresse,quartier,politique_ville,code_postal,ville,oriente_par,nb_absences,observation) VALUES 
(10,'3 Cheminement S. Valadon','Porte 28',NULL,0,'31200','TOULOUSE',NULL,0,NULL),
(20,'25 Chemin du Séminaire','Appt 4 - Rés. Les Floralies',NULL,0,'31200','TOULOUSE',NULL,1,NULL),
(30,'69 Rue Pierre Cazeneuve','Rés. Cazeneuve - Bât. A',NULL,0,'31200','TOULOUSE',NULL,0,NULL),
(40,'12 Rue Cabrel PAILLOLE','Appt 105',NULL,0,'31200','TOULOUSE',NULL,0,NULL),
(50,NULL,NULL,NULL,0,NULL,NULL,NULL,0,NULL),
(60,NULL,NULL,NULL,0,NULL,NULL,NULL,0,NULL),
(70,'6 Rue des Erables',NULL,NULL,0,'31200','TOULOUSE',NULL,3,NULL),
(80,'20 Rue Emile Caffort','Appt 400','Négreneys',1,'31200','TOULOUSE','A.S.',1,'Observations'),
(90,NULL,NULL,NULL,0,NULL,NULL,NULL,0,NULL),
(100,'27 Imp. Lt Raphaël Folliot','Appt 15 ',NULL,0,'31200','TOULOUSE',NULL,0,NULL),
(110,'155 Chemin des Izards','Rés. Village 8','Les Izards - La Vache',0,'31200','TOULOUSE',NULL,0,NULL),
(120,'155 Chemin des Izards','Rés. Village 8','Les Izards - La Vache',0,'31200','TOULOUSE',NULL,0,NULL);
/*!40000 ALTER TABLE `familles` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table `personnes`
--

LOCK TABLES `personnes` WRITE;
/*!40000 ALTER TABLE `personnes` DISABLE KEYS */;
INSERT INTO `personnes` (id, famille_id, lien_id, nom, prenom, sexe, date_naissance, num_portable, adresse_mail) VALUES

(11,10, 1,'Aa14','ppal','F','1970-11-01','0616182436',NULL),

(21,20, 1,'Ab14','ppal','H','1985-07-08','0695430475',NULL),
(22,20, 2,'Ab14','conj','F','1985-07-08','0695430475',NULL),

(31,30, 1,'Ac15','ppal','F','1985-07-08','0695430475',NULL),
(32,30, 2,'Ac15','conj','H','1985-07-08','0695430475',NULL),
(33,30, 3,'Ac15','enf','H','1985-07-08','0695430475',NULL),

(41,40, 1,'Ad15','ppal','F','1985-07-08','0695430475',NULL),
(42,40, 2,'Ad15','conj','H','1985-07-08','0695430475',NULL),
(43,40, 3,'Ad15','enf','H','1985-07-08','0695430475',NULL),
(44,40, 3,'Ad15','div','H','1985-07-08','0695430475',NULL),

(51,50, 1,'Ae15','ppal','F','1970-11-01','0616182436',NULL),
(61,60, 1,'Af15','ppal','F','1970-11-01','0616182436',NULL),

(71,70, 1,'Ta15','ppal','F','1970-11-01','0616182436',NULL),
(81,80, 1,'Tb16','ppal','F','1970-11-01','0616182436',NULL),

(91,90, 1,'Ca16','ppal','F','1970-11-01','0616182436',NULL),
(101,100, 1,'Cb16','ppal','F','1970-11-01','0616182436',NULL),
(111,110, 1,'Cc16','ppal','F','1970-11-01','0616182436',NULL),
(121,120, 1,'Cd14','ppal','F','1970-11-01','0616182436',NULL);

/*!40000 ALTER TABLE `personnes` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table `CONTRATS`
--

-- Contrats sur mardi jaune

LOCK TABLES `contrats` WRITE;
/*!40000 ALTER TABLE `contrats` DISABLE KEYS */;
INSERT INTO `contrats` (id,famille_id,recurrence,temporaire, 
date_debut,date_fin, permanence_id,transaction_id,horaire_id,
planning_permanence_date,changement_horaire_id) VALUES 

-- 1.a - Colis

-- Ca16
(91,90,1,0, '2020-09-08','2023-09-08', 1,2,3, null,null),

-- Cb16
(101,100,1,0, '2020-09-08','2023-09-08', 1,2,3, null,null),

-- (KO) Cc16 - inactif
(111,110,1,0, '2020-09-08','2021-09-08', 1,2,3, null,null),

-- Cd14
(121,120,1,0, '2020-09-08','2023-09-08', 1,2,1, null,null),


-- 1.b - Achats

-- Aa14
(11,10,1,0, '2020-09-08','2022-09-08', 1,1,1, null,null),
(12,10,2,0, '2022-09-08','2023-02-02', 1,1,1, null,null),

-- Ab14
(21,20,1,0, '2020-09-08','2023-09-08', 1,1,1, null,null),

-- pour 2022-07-12 :
-- (KO) Ac15 - reported_to_later (skipped)
(31,30,1,0, '2020-09-08','2023-09-08', 1,1,2, '2022-07-26',null),
-- Ad15 - reported_from_earlier (added)
(41,40,1,0, '2020-09-08','2023-09-08', 1,1,2, '2022-07-12',null),

-- Ae15
(51,50,1,0, '2020-09-08','2023-09-08', 1,1,2, null,null),

-- (KO) Af15 - contrat_inactif
(61,60,1,0, '2020-09-08','2021-09-08', 1,1,2, null,null),


-- 1.c - Temporaires

-- Ta15
(71,70,1,1, '2020-09-08','2023-09-08', 1,1,2, null,null),

-- Tb16
(81,80,1,1, '2020-09-08','2023-09-08', 1,1,3, null,null);


/*!40000 ALTER TABLE `contrats` ENABLE KEYS */;
UNLOCK TABLES;



--
-- Table VISITES (epicerie_visites)
--

-- Visites sur les permanences du mardi jaune

LOCK TABLES `epicerie_visites` WRITE;
/*!40000 ALTER TABLE `epicerie_visites` DISABLE KEYS */;

-- TODO : ajouter total_colis à côté de total_achats
-- TODO : virer presence et transaction_id

-- PRÉSENT
-- SET @permday = '2022-05-31';

-- FUTUR
-- SET @permday = '2022-07-12';

-- PASSÉ 
-- SET @permday = '2022-05-03';
SET @permday = '2022-05-17';

INSERT INTO `epicerie_visites` 
(planning_permanence_date, contrat_id, utilisateur_id, 
-- a ajouter
-- absence, 
transaction_id,
poids_sec, `poids_frais`, `lait`, 
`total_achats`, `prix_total`, `paiement`, `espece`, `dette`) VALUES 

-- Aa14 ach
(@permday, 12, 10, 1, null, null, null, 10.25, 100, 10, 1, 90),
-- Ab14 ach absent par défaut
-- Ac15 ach reporté
-- Ad15 ach absent déclaré (absence=true)
(@permday, 41, 10, 1, null, null, null, 0,0,0, 1, 0),
-- Ae15
(@permday, 51, 10, 1, null, null, null, 50.25, 500, 50, 0, 450),
-- Af15 ach inactif

-- Ta15 temp
(@permday, 71, 10, 1, null, null, null, 70.25, 700, 70, 1, 630),
-- Tb16 temp
(@permday, 81, 10, 1, null, null, null, 80.25, 800, 80, 0, 720),

-- Ca16
(@permday, 91, 10, 1, 90.2, 5.4, 2.5, 90.25, 900, 90, 1, 810),
-- Cb16
(@permday, 101, 10, 1, 10.2, 5.4, 2.5, 100.25, 100, 100, 1, 900),
-- Cc16 absent déclaré
(@permday, 111, 10, 1, 11.2, 5.4, 2.5, 110.25, 110, 100, 1, 100),
-- Cd14
(@permday, 121, 10, 1, 12.2, 5.4, 2.5, 120.25, 120, 100, 1, 110);


/*!40000 ALTER TABLE `epicerie_visites` ENABLE KEYS */;
UNLOCK TABLES;


