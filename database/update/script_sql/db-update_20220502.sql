

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
start transaction;

USE _database_;

--Ajout de 2 nouvelles permanences le samedi
INSERT INTO `permanences` (`id`, `nom`) VALUES (NULL, 'samedi violet'), (NULL, 'samedi mauve');

--Ajout d'un nouveau lien : divers
INSERT INTO `liens` (`id`, `nom`) VALUES (NULL, 'divers');

--Ajout de la date de premier contact avec la famille
ALTER TABLE `familles` ADD `contact_date` DATE NOT NULL DEFAULT '1970-01-01' AFTER `vu_cisp`;
--Ajout du nombre d'abscences d'une famille
ALTER TABLE `familles` ADD `nb_absences` INT NOT NULL DEFAULT '0' AFTER `contact_date`;
--Ajout des champs created et modified a Familles
ALTER TABLE `familles` ADD `created` DATETIME NULL AFTER `observation`, ADD `modified` DATETIME NULL AFTER `created`;

--Ajout des champs created et modified a Contrats
ALTER TABLE `contrats` ADD `created` DATETIME NULL AFTER `observation`, ADD `modified` DATETIME NULL AFTER `created`;
--Colonne renommée
ALTER TABLE `contrats` CHANGE `frais_paye` `frais` TINYINT(4) NULL DEFAULT NULL;
--Ajout de l'état des frais (payé ou non)
ALTER TABLE `contrats` ADD `frais_paid` BOOLEAN NOT NULL DEFAULT FALSE AFTER `frais`;

--Ajout des champs created et modified
ALTER TABLE `epicerie_visites` ADD `created` DATETIME NULL AFTER `transaction_id`, ADD `modified` DATETIME NULL AFTER `created`;

--Suppression du statut d'une personne
ALTER TABLE `personnes` DROP `statut`;

-- fin transaction, on commit tout ou rien
commit;
