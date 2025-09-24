
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

-- Champs non null de Utilisateurs
ALTER TABLE `utilisateurs` CHANGE `nom` `nom` VARCHAR(60) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;
ALTER TABLE `utilisateurs` CHANGE `prenom` `prenom` VARCHAR(60) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;
ALTER TABLE `utilisateurs` CHANGE `role_id` `role_id` INT(10) UNSIGNED NOT NULL;


update roles set nom = left(nom,20);
ALTER TABLE `roles` CHANGE `nom` `nom` VARCHAR(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;
ALTER TABLE `roles` ADD `nom_visible` VARCHAR(30) NOT NULL AFTER `nom`;



delete from logs;
delete from roles_utilisateurs;
delete from utilisateurs;
delete from roles;

set foreign_key_checks=0;
/*!40000 ALTER TABLE `equipes` DISABLE KEYS */;
delete from equipes;
/*!40000 ALTER TABLE `equipes` ENABLE KEYS */;
set foreign_key_checks=1;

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
-- (EP 20/04/22)
-- Utilisateurs (avec leur role par défaut)`
-- Insert 1 user (bénévole) pour certains roles
-- Password (meme pour tout le monde) = pz9Uk
--
-- Voir la liste des roles dans init_data.sql pour référence
--

LOCK TABLES `utilisateurs` WRITE;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;

INSERT INTO `utilisateurs` (id, `email`, `prenom`, `nom`, role_id, can_connect, `password`, `created`, `modified`, `telephone`, `adresse`, `date_entree`, `date_sortie`, `observation`) VALUES

(1, 'pres@role.fr', 'Pres', 'Ident', 101, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(2, 'tres@role.fr', 'Tres', 'Orier', 102, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(3, 'secr@role.fr', 'Secr', 'Etaire', 103, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

(4, 'mag@role.fr', 'Magas', 'Inier', 201, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

(5, 'resp_benef@role.fr', 'Resp', 'Benef', 401, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(6, 'cisp@role.fr', 'CI', 'SP', 402, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(7, 'acc@role.fr', 'Acc', 'Ueil', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(8, 'caiss@role.fr', 'Caiss', 'Ier', 410, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(9, 'prep@role.fr', 'Prepar', 'Ateur', 411, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(10, 'vend@role.fr', 'Vend', 'Eur', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

(11, 'adminall@role.fr', 'Admin', 'All', 1, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL);

/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;


--
-- (N) Roles pour chaque Utilisateur`
--

LOCK TABLES `roles_utilisateurs` WRITE;
/*!40000 ALTER TABLE `roles_utilisateurs` DISABLE KEYS */;

INSERT INTO `roles_utilisateurs` (`utilisateur_id`, `role_id`) VALUES

(1,101),

(2,102),
(2,103),

(3,103),
(3,104),
(3,201),

(4,201),
(4,202),
(4,301),

(5,401),
(5,402),
(5,403),
(5,404),
(5,405),

(6,402),
(6,406),
(6,407),

(7,408),

(8,410),
(8,409),
(8,411),
(8,412),
(8,413),
(8,414),

(9,411),

(10,412),



(11,1),

(11,101),
(11,102),
(11,103),
(11,104),

(11,201),
(11,202),

(11,301),

(11,401),
(11,402),
(11,403),
(11,404),
(11,405),
(11,406),
(11,407),
(11,408),
(11,409),
(11,410),
(11,411),
(11,412),
(11,413),
(11,414),

(11,501),
(11,502),
(11,503),

(11,601),
(11,602),

(11,701),
(11,702),

(11,901),

(11,1001),
(11,1002),

(11,1101),
(11,1102),

(11,1201),

(11,1301),
(11,1302),

(11,1401),
(11,1402),

(11,1501),
(11,1502),

(11,1601),
(11,1602),

(11,1701),
(11,1702),
(11,1703),
(11,1704),
(11,1705);

/*!40000 ALTER TABLE `roles_utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;







-- Fin transaction (tout ou rien)
COMMIT;
