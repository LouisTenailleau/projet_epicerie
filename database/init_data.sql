-- MySQL dump 10.13  Distrib 8.0.22, for Win64 (x86_64)
--
-- Host: localhost    Database: epicerie
-- ------------------------------------------------------
-- Server version	8.0.21

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- USE epicerie;




-- *************************************************************************************************
-- I - UTILISATEURS DU SYSTEME (BENEVOLES ou EQUIPIERS de l'association, producteurs des services)
-- *************************************************************************************************

-- A faire manuellement avant de changer les utilisateurs :
-- delete from logs;
-- delete from roles_utilisateurs;
-- delete from utilisateurs;
-- delete from roles;
/*!40000 ALTER TABLE `equipes` DISABLE KEYS */;
-- delete from equipes;
/*!40000 ALTER TABLE `equipes` ENABLE KEYS */;



--
-- Equipes (ou départements ou groupes)
--

LOCK TABLES `equipes` WRITE;
/*!40000 ALTER TABLE `equipes` DISABLE KEYS */;

INSERT INTO equipes (id, parent_id, nom, description) VALUES 

  (1000, NULL,'Administration Systeme',NULL),

  (1, NULL,'Gouvernance (bureau)',NULL),
  
  (2, NULL,'Achats (appro. général)',NULL),
  
  (3, NULL,'Logistique générale',NULL),
  
  (4, NULL,'Épicerie Graine2Vie',NULL),
  
  (5, NULL,'Solidaribus (Logistique & Maraude)',NULL),
  
  (6, NULL,'Chorale KoKeLiKo',NULL),
  
  (7, NULL,'Café-Logos',NULL),
  
  (8, NULL,'Resto-Rue',NULL),
  
  (9, 8,'Resto-Rue / Distribution',NULL),
  (10, 9,'Resto-Rue / Distribution / Equipe A',NULL),
  (11, 9,'Resto-Rue / Distribution / Equipe B',NULL),
  
  (12, 8,'Resto-Rue / Cuisine',NULL),
  (13, 12,'Resto-Rue / Cuisine / Equipe A',NULL),
  (14, 12,'Resto-Rue / Cuisine / Equipe B',NULL),
  
  (15, NULL,'Musicothérapie',NULL),
  (16, NULL,'NPT - Comité Noël Pour Tous',NULL),
  
  (17, NULL,'DIVERS',NULL);

/*!40000 ALTER TABLE `equipes` ENABLE KEYS */;
UNLOCK TABLES;



--
-- Roles pour chaque équipe (environ 50 roles)
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` (id, nom, nom_visible, equipe_id) VALUES  
                    
--                  (1, 'Administrateur', NULL),
                    (1, 'Administrateur', 'Administrateur', 1000),
                    
                    (101, 'Président', 'Présidence', 1),
                    (102, 'Trésorier', 'Trésorerie', 1),
                    (103, 'Secrétaire', 'Secrétariat & Administratif',1),
                    (104, 'C.A', "Conseil d'Administration",1),
                    
                    (201, 'Magasinier', 'Magasinier',2),
                    (202, 'Appro.', 'Approvisionnement',2),

                    (301, 'Logistique Resp', 'Logistique Resp.',3),

                    (401, 'Bénéficiaires Resp', 'Bénéficiaires Resp.',4),
                    (402, 'C.I.S.P.', 'C.I.S.P.',4),
                    (403, 'A.S.', 'A.S',4),
                    (404, 'Comm. Suivi Dossiers', 'Commission Suivi Dossiers',4),
                    (405, 'Inscription D.A.', 'Inscription D.A.',4),
                    (406, 'Contrats', 'Contrats, carte, frais dossier',4),
                    (407, 'Secrétaire Epicerie', 'Secrétariat (épicerie)',4),
                    (408, 'Accueil', 'Accueil',4),
                    (409, 'Suivi social, Ecoute', 'Suivi social & Ecoute',4),
                    (410, 'Caisse', 'Caisse',4),
                    (411, 'Préparateur', 'Préparateur (colis)',4),
                    (412, 'Vendeur', 'Vendeur (achats)',4),
                    (413, 'Service Civique', 'Service Civique',4),
                    (414, 'Stagiaire', 'Stagiaire',4),

                    (501, 'Solidaribus Resp', 'Solidaribus Resp. service',5),
                    (502, 'Solidaribus Resp éq.', 'Solidaribus Resp. équipe',5),
                    (503, 'Solidaribus bénévole', 'Solidaribus bénévole',5),

                    (601, 'Kokeliko Resp', 'Kokeliko Resp.',6),
                    (602, 'Kokeliko bénévole', 'Kokeliko bénévole',6),

                    (701, 'Café-Logos Resp', 'Café-Logos Resp.',7),
                    (702, 'Café-Logos bénévole', 'Café-Logos bénévole',7),

                    (901, 'R-R/Dist/Resp', 'R-R/Dist/Resp',9),
                    (1001, 'R-R/Dist/Eq-A/Resp', 'R-R/Dist/Eq-A/Resp',10),
                    (1002, 'R-R/Dist/Eq-A', 'R-R/Dist/Eq-A',10),
                    (1101, 'R-R/Dist/Eq-B/Resp', 'R-R/Dist/Eq-B/Resp',11),
                    (1102, 'R-R/Dist/Eq-B', 'R-R/Dist/Eq-B',11),

                    (1201, 'R-R/Cuis/Resp', 'R-R/Cuis/Resp', 12),
                    (1301, 'R-R/Cuis/Eq-A/Resp', 'R-R/Cuis/Eq-A/Resp',13),
                    (1302, 'R-R/Cuis/Eq-A', 'R-R/Cuis/Eq-A',13),
                    (1401, 'R-R/Cuis/Eq-B/Resp', 'R-R/Cuis/Eq-B/Resp',14),
                    (1402, 'R-R/Cuis/Eq-B', 'R-R/Cuis/Eq-B',14),

                    (1501, 'Musicothérapie Resp', 'Musicothérapie Resp.',15),
                    (1502, 'Musicothérapie bénév', 'Musicothérapie bénévole',15),

                    (1601, 'NPT Resp', 'NPT Resp.',16),
                    (1602, 'NPT bénévole', 'NPT bénévole',16),

                    (1701, 'Travaux', 'Travaux',17),
                    (1702, 'Entretien & Ménage', 'Entretien & Ménage',17),
                    (1703, 'Informatique', 'Informatique',17),
                    (1704, 'RhySA', 'RhySA (resp. H&S alim.)',17),
                    (1705, 'Calligraphie', 'Calligraphie',17);


/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;



--
-- Utilisateurs (avec leur role par défaut)`
--

LOCK TABLES `utilisateurs` WRITE;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;



--
-- Roles pour chaque Utilisateur`
--


LOCK TABLES `roles_utilisateurs` WRITE;
/*!40000 ALTER TABLE `roles_utilisateurs` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles_utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;





--
-- Données par défaut de la table `messages`
--

INSERT INTO `messages` (`id`, `message`) VALUES
(1, 'Message 1 en provenance de BD'),
(2, 'Message 2 en provenance de BD');








-- ******************************************************************
-- II - BENEFICIAIRES de l'association (destinataires des services)
-- ******************************************************************

--
-- Dumping data for table `contrats`
--

LOCK TABLES `contrats` WRITE;
/*!40000 ALTER TABLE `contrats` DISABLE KEYS */;
-- INSERT INTO `contrats` VALUES (0,'2021-01-01',NULL,NULL,NULL,0,1,2,3,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `contrats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `epicerie_visites`
--

LOCK TABLES `epicerie_visites` WRITE;
/*!40000 ALTER TABLE `epicerie_visites` DISABLE KEYS */;
/*!40000 ALTER TABLE `epicerie_visites` ENABLE KEYS */;
UNLOCK TABLES;




--
-- Dumping data for table `horaires`
--

LOCK TABLES `horaires` WRITE;
/*!40000 ALTER TABLE `horaires` DISABLE KEYS */;
INSERT INTO `horaires` VALUES 
  (3,'14:00:00','15:00:00'),
  (4,'15:00:00','16:00:00'),
  (5,'16:00:00','17:00:00'),
  (1,'10:00:00','11:00:00'),
  (2,'11:00:00','12:00:00');
/*!40000 ALTER TABLE `horaires` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Dumping data for table `liens`
--

LOCK TABLES `liens` WRITE;
/*!40000 ALTER TABLE `liens` DISABLE KEYS */;
INSERT INTO `liens` VALUES (2,'conjoint'),(3,'enfant'),(1,'principal'),(4,'divers'),(NULL, 'hébergeur');
/*!40000 ALTER TABLE `liens` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Dumping data for table `personnes`
--

LOCK TABLES `personnes` WRITE;
/*!40000 ALTER TABLE `personnes` DISABLE KEYS */;
/*!40000 ALTER TABLE `personnes` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Dumping data for table `permanences`
--

LOCK TABLES `permanences` WRITE;
/*!40000 ALTER TABLE `permanences` DISABLE KEYS */;
-- (1,'mardi vert'), (2,'mardi jaune'),
-- (5, 'samedi violet'), (6, 'samedi mauve');
INSERT INTO `permanences` VALUES 
(1,'mardi','jaune'), (2,'mardi','vert'),
(3,'vendredi','bleu'),(4,'vendredi','rose'),
(5, 'samedi','orange'), (6, 'samedi','violet');
/*!40000 ALTER TABLE `permanences` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Dumping data for table `planning_permanences`
--

LOCK TABLES `planning_permanences` WRITE;
/*!40000 ALTER TABLE `planning_permanences` DISABLE KEYS */;
INSERT INTO `planning_permanences` VALUES 

('2022-01-04',2),
('2022-01-07',4),
('2022-01-08',6),

-- fermeture mt31 (fin juillet et tout aout => NULL)
('2022-07-27',NULL),
('2022-07-28',NULL),
('2022-07-29',NULL),
('2022-07-30',NULL),
('2022-07-31',NULL);

/*!40000 ALTER TABLE `planning_permanences` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,'achat'),(2,'colis');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;


/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2021-03-16 14:35:50

INSERT INTO `article_groups` (`ordre`, `nom`) VALUES 
    ('1', 'Produits secs'), 
    ('2', 'Produits frais'),
    ('3', 'Congeles'),
    ('4', 'Autres');

INSERT INTO `Articles` (`article_groups_id`,`ordre`,`nom`) VALUES
    ('1','1','Assiettes micro-ondes'),
    ('1','2','Biscuits, Céréales, Chocos'),
    ('1','3','Boissons'),
    ('1','4','Bonbons, Confiseries'),
    ('1','5','Cafés, Chicorées'),
    ('1','6','Chocolats (Tablettes et Poudres)'),
    ('1','7','Compotes, Semoules, Riz au lait'),
    ('1','8','Condiments'),
    ('1','9','Confitures'),
    ('1','10','Conserves'),
    ('1','11','Couscous, Semoule'),
    ('1','12','Farines'),
    ('1','13','Huiles'),
    ('1','14','Lait'),
    ('1','15','Pates'),
    ('1','16','Produits apéritifs'),
    ('1','17','Purée'),
    ('1','18','Riz'),
    ('1','19','Soupe'),
    ('1','20','Sucre'),
    ('1','21','Divers'),
    
    ('2','1','Beurre et Laitages'),
    ('2','2','Fromages'),
    ('2','3','Fruits'),
    ('2','4','Légumes'),
    ('2','5','Oeufs'),
    ('2','6','Pizzas, Salades'),
    ('2','7','Plats cuisinés'),
    ('2','8','Poissons'),
    ('2','9','Viandes et Charcuteries'),
    ('2','10','Viennoiseries et Pains'),
    ('2','11','Yaourt et Crèmes'),
    ('2','12','Divers'),

    ('3','1','Desserts et Glaces'),
    ('3','2','Plats Cuisinés'),
    ('3','3','Poissons'),
    ('3','4','Viandes'),
    ('3','5','Divers'),
    
    ('4','1','Cadeaux, Jouets'),
    ('4','2','Chaussures, Vêtements'),
    ('4','3','Cosmétiques'),
    ('4','4','Couches Bébé, Lingettes'),
    ('4','5','Hygiène'),
    ('4','6','Ménagers et divers');


COMMIT;