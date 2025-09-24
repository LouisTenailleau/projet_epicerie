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


--
-- Table structure for table `equipes`
--

DROP TABLE IF EXISTS `equipes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned NULL,
  `nom` varchar(50) NOT NULL,
  `description` text default null,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`),
  CONSTRAINT `FK_equipe_parentId` FOREIGN KEY (`parent_id`) REFERENCES `equipes`(`id`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(20) NOT NULL,
  `nom_visible` varchar(30) NOT NULL,
  `equipe_id` INT(10) UNSIGNED NULL,
  `description` text default null,
  PRIMARY KEY (`id`),
  CONSTRAINT `FK_role_idEquipe` FOREIGN KEY (`equipe_id`) REFERENCES `equipes`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateurs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `nom` varchar(60) NOT NULL,
  `prenom` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int unsigned NOT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `date_naissance` DATE DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `code_postal` CHAR(6) DEFAULT NULL,
  `ville` VARCHAR(42) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `date_entree` DATE DEFAULT NULL,
  `date_sortie` DATE DEFAULT NULL,
  `observation` text default null,
  `can_connect` BOOLEAN NOT NULL DEFAULT FALSE,
  PRIMARY KEY (`id`),
  KEY `utilisateurs_ibfk_1_idx` (`role_id`),
  CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2021-03-16 14:35:50

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(1) unsigned NOT NULL,
  `message` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



DROP TABLE IF EXISTS logs;
CREATE TABLE logs ( 
  `id` INT unsigned NOT NULL AUTO_INCREMENT, 
  `utilisateur_id` INT UNSIGNED NOT NULL,
  `date` DATETIME NOT NULL , 
  `description` VARCHAR(200) NOT NULL ,
  PRIMARY KEY (`id`),
  CONSTRAINT `FK_utilisateur_id` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS roles_utilisateurs;
CREATE TABLE roles_utilisateurs ( 
    utilisateur_id INT(10) UNSIGNED NOT NULL, 
    role_id INT(10) UNSIGNED NOT NULL, 
    PRIMARY KEY (utilisateur_id, role_id), 
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateurs(id), 
    FOREIGN KEY (role_id) REFERENCES Roles(id) 
) ENGINE INNODB;






-- ******************************************************************
-- II - BENEFICIAIRES de l'association (destinataires des services)
-- ******************************************************************

--
-- Table structure for table `familles`
--

DROP TABLE IF EXISTS `familles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `familles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `adresse` varchar(50) DEFAULT NULL,
  `complement_adresse` varchar(42) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `quartier` varchar(42) DEFAULT NULL,
  `politique_ville` tinyint(1) DEFAULT NULL,
  `code_postal` char(6) DEFAULT NULL,
  `ville` varchar(42) DEFAULT NULL,
  `oriente_par` varchar(42) DEFAULT NULL,
  `vu_cisp` DATE NULL,
  `contact_date` DATE NOT NULL DEFAULT '1970-01-01',
  `nb_absences` INT NOT NULL DEFAULT '0',
  `observation` text default null,
  `created` DATETIME NULL, 
  `modified` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `personnes`
--

DROP TABLE IF EXISTS `personnes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personnes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(42) DEFAULT NULL,
  `prenom` varchar(42) DEFAULT NULL,
  `sexe` char(1) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `famille_id` int unsigned NOT NULL,
  `lien_id` int unsigned NOT NULL,
  `num_portable` varchar(15) DEFAULT NULL,
  `adresse_mail` varchar(70) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personnes_ibfk_1` (`famille_id`),
  KEY `personnes_ibfk_2` (`lien_id`),
  CONSTRAINT `personnes_ibfk_1` FOREIGN KEY (`famille_id`) REFERENCES `familles` (`id`),
  CONSTRAINT `personnes_ibfk_2` FOREIGN KEY (`lien_id`) REFERENCES `liens` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;



--
-- Table structure for table `contrats`
--
DROP TABLE IF EXISTS `contrats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contrats` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `date_debut` date NOT NULL,
  `duree` tinyint unsigned DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `permanence_id` int unsigned DEFAULT NULL,
  `famille_id` int unsigned NOT NULL,
  `recurrence` tinyint NOT NULL,
  `transaction_id` int unsigned DEFAULT NULL,
  `horaire_id` int unsigned DEFAULT NULL,
  `frais` INT(4) DEFAULT NULL,
  `frais_paid` BOOLEAN NOT NULL DEFAULT FALSE,
  `temporaire` BOOLEAN NOT NULL DEFAULT FALSE,
  `planning_permanence_date` date DEFAULT NULL COMMENT 'Changement exceptionnel de jour de permanence suite a une absence justifiee',
  `changement_horaire_id` int unsigned DEFAULT NULL COMMENT 'Changement exceptionnel de creneau horaire pour le meme jour',
  `observation` text default null,
  `created` DATETIME NULL, 
  `modified` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recurrence_UNIQUE` (`recurrence`,`famille_id`),
  KEY `contrat_ibfk_4_idx` (`transaction_id`),
  KEY `contrats_ibfk_1` (`horaire_id`),
  KEY `contrats_ibfk_3` (`permanence_id`),
  KEY `contrats_ibfk_2_idx` (`famille_id`),
  KEY `contrats_ibfk_5_idx` (`planning_permanence_date`),
--  CONSTRAINT `contrats_ibfk_1` FOREIGN KEY (`horaire_id`) REFERENCES `horaires` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `contrats_ibfk_1` FOREIGN KEY (`horaire_id`) REFERENCES `horaires` (`id`),
  -- si on supprime une famille, on supprime aussi ses contrats
  CONSTRAINT `contrats_ibfk_2` FOREIGN KEY (`famille_id`) REFERENCES `familles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contrats_ibfk_3` FOREIGN KEY (`permanence_id`) REFERENCES `permanences` (`id`),
  CONSTRAINT `contrats_ibfk_4` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  CONSTRAINT `contrats_ibfk_5` FOREIGN KEY (`planning_permanence_date`) REFERENCES `planning_permanences` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



--
-- Table structure for table `epicerie_visites`
--

DROP TABLE IF EXISTS `epicerie_visites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `epicerie_visites` (
  `contrat_id` int unsigned NOT NULL,
  `planning_permanence_date` date NOT NULL,
  `poids_sec` decimal(4,2) DEFAULT '0.00',
  `poids_frais` decimal(4,2) DEFAULT '0.00',
  `lait` decimal(4,2) DEFAULT '0.00',
  `total_achats` decimal(5,2) DEFAULT '0.00',
  `total_colis` DECIMAL(5,2) DEFAULT '0.00',
  `prix_total` decimal(5,2) DEFAULT '0.00',
  `paiement` decimal(5,2) DEFAULT '0.00',
  `total_colis` DECIMAL(5,2) NULL DEFAULT '0.00',
  `cb` DECIMAL(5,2) NULL DEFAULT '0.00',
  `especes` DECIMAL(5,2) NULL DEFAULT '0.00',
  `chq_ca` DECIMAL(5,2) NULL DEFAULT '0.00',
  `sole` TINYINT UNSIGNED NULL DEFAULT '0', 
  `dette` decimal(5,2) NULL DEFAULT '0.00',
  `observation` text default null,
  `rectification_achats` text default null,
  `utilisateur_id` int unsigned DEFAULT NULL,
  `transaction_id` int unsigned,
  `absences` INT(1) UNSIGNED NOT NULL,
  `etat` INT(1) UNSIGNED NOT NULL DEFAULT '0',  
  `date_report` DATE NULL DEFAULT NULL,
  `created` DATETIME NULL, 
  `modified` DATETIME NULL,
  `etat_modified` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP	,
  PRIMARY KEY (`contrat_id`,`planning_permanence_date`),
  KEY `visites_epicerie_FK_2` (`utilisateur_id`),
  KEY `visites_epicerie_FK_3_idx` (`planning_permanence_date`),
  KEY `visites_epicerie_FK_4_idx` (`transaction_id`),
  CONSTRAINT `visites_epicerie_FK_1` FOREIGN KEY (`contrat_id`) REFERENCES `contrats` (`id`),
  CONSTRAINT `visites_epicerie_FK_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`),
  CONSTRAINT `visites_epicerie_FK_3` FOREIGN KEY (`planning_permanence_date`) REFERENCES `planning_permanences` (`date`),
  CONSTRAINT `visites_epicerie_FK_4` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  CONSTRAINT `visites_epicerie_FK_5` FOREIGN KEY (`date_report`) REFERENCES `planning_permanences`(`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;






--
-- Table structure for table `horaires`
--

DROP TABLE IF EXISTS `horaires`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `horaires` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `liens`
--

DROP TABLE IF EXISTS `liens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liens` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(15) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom_UNIQUE` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `permanences`
--

DROP TABLE IF EXISTS `permanences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permanences` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(15) NOT NULL,
  `couleur` varchar(7) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;



--
-- Table structure for table `planning_permanences`
--

DROP TABLE IF EXISTS `planning_permanences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `planning_permanences` (
  `date` date NOT NULL,
  `permanence_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`date`),
  UNIQUE KEY `date_UNIQUE` (`date`),
  KEY `planning_permanences_FK_1_idx` (`permanence_id`),
  CONSTRAINT `planning_permanences_FK_1` FOREIGN KEY (`permanence_id`) REFERENCES `permanences` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;



--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(15) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_UNIQUE` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

DROP TABLE IF EXISTS `article_groups`;
CREATE TABLE `article_groups` ( 
    `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT, 
    `ordre` INT(5) UNSIGNED NOT NULL , 
    `nom` VARCHAR(50) NOT NULL , 
    PRIMARY KEY (`id`), 
    UNIQUE (`ordre`)
) ENGINE = InnoDB;

DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` ( 
    `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT, 
    `article_groups_id` INT(5) UNSIGNED NOT NULL , 
    `ordre` INT(5) UNSIGNED NOT NULL , 
    `nom` VARCHAR(50) NOT NULL , 
    PRIMARY KEY (`id`),
    FOREIGN KEY (article_groups_id) REFERENCES article_groups(id)
) ENGINE = InnoDB;

DROP TABLE IF EXISTS `achat_lignes`;
CREATE TABLE `achat_lignes` ( 
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT, 
    `date` DATE NOT NULL , 
    `contrat_id` INT(10) UNSIGNED NOT NULL , 
    `article_id` INT(5) UNSIGNED NOT NULL , 
    `q50` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q100` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q150` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q200` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q250` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q300` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q350` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `q400` INT(3) UNSIGNED NULL DEFAULT NULL , 
    `autre_montant` INT(3) UNSIGNED NULL DEFAULT NULL , 
    PRIMARY KEY (`id`, `date`, `contrat_id`, `article_id`),
    FOREIGN KEY (`date`,`contrat_id`) REFERENCES epicerie_visites(`planning_permanence_date`,`contrat_id`),
    FOREIGN KEY (`article_id`) REFERENCES Articles(`id`)
) ENGINE = InnoDB;
COMMIT;