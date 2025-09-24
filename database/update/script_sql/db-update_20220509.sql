

-- Dommage, ca marche pas pour le DDL...
-- Debut transaction (tout ou rien)
start transaction;

USE _database_;

CREATE TABLE roles_utilisateurs ( 
    utilisateur_id INT(10) UNSIGNED NOT NULL, 
    role_id INT(10) UNSIGNED NOT NULL, 
    PRIMARY KEY (utilisateur_id, role_id), 
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id), 
    FOREIGN KEY (role_id) REFERENCES roles(id) 
) ENGINE INNODB;

commit;
