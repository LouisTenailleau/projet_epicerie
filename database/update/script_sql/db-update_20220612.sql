
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;


-- Suppression de tous les anciens benevoles

delete from logs;
delete from roles_utilisateurs;
delete from achat_lignes;
delete from epicerie_visites;
delete from utilisateurs;

-- Suppression de tous les anciens beneficiaires

-- delete from achat_lignes;
-- delete from epicerie_visites;
delete from contrats;
delete from personnes;
delete from familles;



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

-- (1, 'pres@role.fr', 'Pres', 'Ident', 101, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (2, 'tres@role.fr', 'Tres', 'Orier', 102, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (3, 'secr@role.fr', 'Secr', 'Etaire', 103, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

-- (4, 'mag@role.fr', 'Magas', 'Inier', 201, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

-- (5, 'resp_benef@role.fr', 'Resp', 'Benef', 401, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (6, 'cisp@role.fr', 'CI', 'SP', 402, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (7, 'acc@role.fr', 'Acc', 'Ueil', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (8, 'caiss@role.fr', 'Caiss', 'Ier', 410, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (9, 'prep@role.fr', 'Prepar', 'Ateur', 411, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
-- (10, 'vend@role.fr', 'Vend', 'Eur', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),

-- (1000, 'adminall@role.fr', 'Admin', 'All', 1, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL);

-- admin (was 11)
(1000, 'etienne.pallier@laposte.net', 'Etienne', 'Pallier', 1, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),
(1001, 'louis.tnlsvt@gmail.com', 'Louis', 'Tenailleau-Servant', 1, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-04-15 16:38:46', '2022-04-15 17:38:46', NULL, NULL, '2022-04-15', NULL, NULL),


-- --------------------------------
-- 1) Utilisateurs avec role unique
-- --------------------------------

-- pres
(1, 'president@maintendue31.org', 'Christian', 'Soulié', 101, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- tres (tresorier@maintendue31.org)
(2, 'michel.mt31@hotmail.fr', 'Michel', 'Martinez', 102, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- secr secretaire@maintendue31.org
(3, 'christiane.gardes55@orange.fr', 'Christiane', 'Gardes', 103, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- mag
(4, 'magasinier@maintendue31.org', 'Magas', 'Inier', 201, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- CISP
(5, 'cisp@maintendue31.org', 'CI', 'SP', 402, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),


-- ---------------------------------
-- 2) Utilisateurs avec role partagé
-- ---------------------------------

-- RB(s)

(100, 'jsoulie@hotmail.com', 'Jackye', 'Soulié', 401, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- + accueil
(101, 'rb2@maintendue31.org', 'Serge', 'Galiano', 401, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),


-- Accueil(s)

-- Samedi (A,V,C)
(110, 'manonpalmenteri@gmail.com', 'Manon', 'Palminteri', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(111, 'jm@maintendue31.org', 'Jocelyn', 'Mouden', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(112, 'pierre.ferris@gmail.com', 'Pierre', 'Ferris', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(113, 'mb@maintendue31.org', 'Mathieu', 'Bougermouh', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(114, 'b.moret@hotmail.fr', 'Baptiste', 'Moret', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(115, 'cyrille.petite@gmail.com', 'Cyrille', 'Petite', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(116, 'marcoavila57@gmail.com', 'Marco', 'Avila', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),
(117, 'mikaelphilit@hotmail.fr', 'Mickaël', 'Philit', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Samedi'),

(200, 'mb@maintendue31.org', 'Michel', 'Bez', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),

-- soeur M.R.
-- + Frais Dossier
(102, 'amt@maintendue31.org', 'Anne-Marie', 'Trimino', 408, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, NULL),


-- Vendeur(s)

-- + caisse
(300, 'francine.negrie@orange.fr', 'Francine', 'Négri', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi'),

-- mardi (et vendredi)
(301, 'fm@maintendue31.org', 'Farid', 'Moktari', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi'),
(302, 'cv@maintendue31.org', 'Christine', 'Vinel', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi et Vendredi'),
(303, 'rg@maintendue31.org', 'Rosy', 'Gendre', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi et Vendredi'),
(304, 'eb@maintendue31.org', 'Elisa', 'Berezinski', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi et Vendredi'),

-- vend

-- + caisse
(310, 'caty.cabane@gmail.com', 'Catherine', 'Cabane', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Vendredi'),

(311, 'guyizard@wanadoo.fr', 'Francine', 'Izard', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Vendredi'),
(312, 'ab@maintendue31.org', 'Aurélie', 'Bihina', 412, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Vendredi'),


-- Caisse(s)

(400, 'martineguyon8@yahoo.fr', 'Martine', 'Guyon', 410, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi Vert'),
(401, 'gm@maintendue31.org', 'Geneviève', 'Manni', 410, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Mardi Jaune'),
(402, 'martine.rumeaud@orange.fr', 'Martine', 'Rumeau', 410, 1, '$2y$10$sMXzOJyFulLUU7BoJktDceQrIvFR7I7IR0qAP7HC7boXqjkhVArYy', '2022-06-12 16:38:46', '2022-06-12 17:38:46', NULL, NULL, '2018-04-15', NULL, 'Vendredi');

/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;





--
-- (N) Roles pour chaque Utilisateur`
--

LOCK TABLES `roles_utilisateurs` WRITE;
/*!40000 ALTER TABLE `roles_utilisateurs` DISABLE KEYS */;

INSERT INTO `roles_utilisateurs` (`utilisateur_id`, `role_id`) VALUES

-- Admin a tous les roles

-- EP

(1000,1),

(1000,101),
(1000,102),
(1000,103),
(1000,104),

(1000,201),
(1000,202),

(1000,301),

(1000,401),
(1000,402),
(1000,403),
(1000,404),
(1000,405),
(1000,406),
(1000,407),
(1000,408),
(1000,409),
(1000,410),
(1000,411),
(1000,412),
(1000,413),
(1000,414),

(1000,501),
(1000,502),
(1000,503),

(1000,601),
(1000,602),

(1000,701),
(1000,702),

(1000,901),

(1000,1001),
(1000,1002),

(1000,1101),
(1000,1102),

(1000,1201),

(1000,1301),
(1000,1302),

(1000,1401),
(1000,1402),

(1000,1501),
(1000,1502),

(1000,1601),
(1000,1602),

(1000,1701),
(1000,1702),
(1000,1703),
(1000,1704),
(1000,1705),


-- LT

(1001,1),

(1001,101),
(1001,102),
(1001,103),
(1001,104),

(1001,201),
(1001,202),

(1001,301),

(1001,401),
(1001,402),
(1001,403),
(1001,404),
(1001,405),
(1001,406),
(1001,407),
(1001,408),
(1001,409),
(1001,410),
(1001,411),
(1001,412),
(1001,413),
(1001,414),

(1001,501),
(1001,502),
(1001,503),

(1001,601),
(1001,602),

(1001,701),
(1001,702),

(1001,901),

(1001,1001),
(1001,1002),

(1001,1101),
(1001,1102),

(1001,1201),

(1001,1301),
(1001,1302),

(1001,1401),
(1001,1402),

(1001,1501),
(1001,1502),

(1001,1601),
(1001,1602),

(1001,1701),
(1001,1702),
(1001,1703),
(1001,1704),
(1001,1705),






(1,101),

(2,102),

(3,103),

(4,201),

-- cisp
(5,402),

-- JS RB + A,V,C
(100,401),
(100,408),
(100,412),
(100,410),

-- Autres RB

(101,401),
(101,408),

(102,408),
(102,406),

-- Samedi : A,V,C
-- (110,401),
(110,408),
(110,412),
(110,410),

(111,408),
(111,412),
(111,410),

(112,408),
(112,412),
(112,410),

(113,408),
(113,412),
(113,410),

(114,408),
(114,412),
(114,410),

(115,408),
(115,412),
(115,410),

(116,408),
(116,412),
(116,410),

(117,408),
(117,412),
(117,410),


-- Accueil(s)
(200,408),


-- Vendeur(s)

(300,412),
(300,410),

(301,412),
(302,412),
(303,412),
(304,412),

(310,412),
(310,410),

(311,412),
(312,412),


-- CAISSE(s)

(400,410),
(401,410),
(402,410);


/*!40000 ALTER TABLE `roles_utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;







-- Fin transaction (tout ou rien)
COMMIT;
