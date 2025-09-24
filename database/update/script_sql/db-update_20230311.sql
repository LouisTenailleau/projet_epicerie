USE _database_;

-- Debut transaction (tout ou rien)

START TRANSACTION;

-- Création de la table permanences_utilisateurs
CREATE TABLE permanences_utilisateurs(
    utilisateur_id INT (10) UNSIGNED NOT NULL,
    permanence_id INT (20) UNSIGNED NOT NULL,    
    PRIMARY KEY (utilisateur_id, permanence_id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (permanence_id) REFERENCES permanences(id)
);


-- Fin transaction (tout ou rien)
COMMIT;
