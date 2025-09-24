
-- Dommage, les transactions ne marchent pas pour le DDL...
-- Mais ca marche au moins pour les insert et delete

-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;

CREATE TABLE `article_groups` ( 
    `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT, 
    `ordre` INT(5) UNSIGNED NOT NULL , 
    `nom` VARCHAR(50) NOT NULL , 
    PRIMARY KEY (`id`), 
    UNIQUE (`ordre`)
) ENGINE = InnoDB;

CREATE TABLE `articles` ( 
    `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT, 
    `article_groups_id` INT(5) UNSIGNED NOT NULL , 
    `ordre` INT(5) UNSIGNED NOT NULL , 
    `nom` VARCHAR(50) NOT NULL , 
    PRIMARY KEY (`id`),
    FOREIGN KEY (article_groups_id) REFERENCES article_groups(id)
) ENGINE = InnoDB;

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

INSERT INTO `article_groups` (`ordre`, `nom`) VALUES 
    ('1', 'Produits secs'), 
    ('2', 'Produits frais'),
    ('3', 'Congeles'),
    ('4', 'Autres');

INSERT INTO `articles` (`article_groups_id`,`ordre`,`nom`) VALUES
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

-- Fin transaction (tout ou rien)
COMMIT;
