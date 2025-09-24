use epicerie;



-- *************************************************************************************************
-- I - UTILISATEURS DU SYSTEME (BENEVOLES ou EQUIPIERS de l'association, producteurs des services)
-- *************************************************************************************************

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
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;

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

