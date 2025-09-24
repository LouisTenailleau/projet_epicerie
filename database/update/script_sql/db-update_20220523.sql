
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

set foreign_key_checks=0;
TRUNCATE `planning_permanences`;
set foreign_key_checks=1;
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
('2022-01-01', NULL),
('2022-07-27', NULL),
('2022-07-28', NULL),
('2022-07-29', NULL),
('2022-07-30', NULL),
('2022-07-31', NULL),
('2022-08-01', NULL),
('2022-08-02', NULL),
('2022-08-03', NULL),
('2022-08-04', NULL),
('2022-08-05', NULL),
('2022-08-06', NULL),
('2022-08-07', NULL),
('2022-08-08', NULL),
('2022-08-09', NULL),
('2022-08-10', NULL),
('2022-08-11', NULL),
('2022-08-12', NULL),
('2022-08-13', NULL),
('2022-08-14', NULL),
('2022-08-15', NULL),
('2022-08-16', NULL),
('2022-08-17', NULL),
('2022-08-18', NULL),
('2022-08-19', NULL),
('2022-08-20', NULL),
('2022-08-21', NULL),
('2022-08-22', NULL),
('2022-08-23', NULL),
('2022-08-24', NULL),
('2022-08-25', NULL),
('2022-08-26', NULL),
('2022-08-27', NULL),
('2022-08-28', NULL),
('2022-08-29', NULL),
('2022-08-30', NULL),
('2022-08-31', NULL);

/*!40000 ALTER TABLE `planning_permanences` ENABLE KEYS */;
UNLOCK TABLES;

-- Fin transaction (tout ou rien)
COMMIT;
