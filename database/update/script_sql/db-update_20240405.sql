USE _database_;

-- NB1 : 
-- Pour éxécuter cette requete : 
-- cd database/update/
-- ./db-update.sh script_sql/nom-de-ce-script.sql

-- NB2 : 
-- APRÈS EXÉCUTION DE CETTE REQUETE,
-- IL EST PRÉFÉRABLE DE VIDER LE CACHE DE CAKEPHP
-- POUR QUE CETTE MODIF STRUCTURELLE SOIT PRISE EN COMPTE : 
-- rm tmp/cache/models/myapp_cake_model_default_*
-- OU BIEN ENCORE : 
-- bin/cake cache clear_all

-- Debut transaction (tout ou rien)
START TRANSACTION;

-- Supprime les tables si elles existent déjà
DROP TABLE IF EXISTS rendezvous_foyers;
DROP TABLE IF EXISTS rendezvous_settings;
DROP TABLE IF EXISTS rendezvous_creneaux;

-- Table rendezvous_settings 
CREATE TABLE rendezvous_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    generer_avance INT NOT NULL DEFAULT 14,
    activer_generation BOOLEAN NOT NULL DEFAULT true,
    derniere_maj DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table rendezvous_creneaux
CREATE TABLE rendezvous_creneaux (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jour_semaine ENUM('LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI', 'DIMANCHE') NOT NULL,
  heure_debut TIME,
   CONSTRAINT unique_jour_heure UNIQUE (jour_semaine, heure_debut)
);

-- Table rendezvous_foyers
CREATE TABLE rendezvous_foyers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prenom VARCHAR(255),
  nom VARCHAR(255),
  email VARCHAR(255),
  tel VARCHAR(20),
  date_heure DATETIME,
  annulation_token VARCHAR(255),
  modification_token VARCHAR(255),
  confirmation_token VARCHAR(255),
  motif_annulation TEXT,
  status ENUM('CONFIRMED', 'REFUSED', 'CANCELLED', 'ABSENT', 'DONE') NOT NULL DEFAULT 'CONFIRMED',
  situation ENUM('ETUDIANTS', 'RETRAITES', 'HANDICAP', 'SALARIES', 'CHOMEURS', 'INDEPENDANTS', 'AUTRE') NOT NULL,
  liste_noire BOOLEAN DEFAULT FALSE,
  liste_noire_motif TEXT,
  liste_noire_date_fin DATETIME DEFAULT NULL,
  created DATETIME DEFAULT NULL,
  modified DATETIME DEFAULT NULL
);


-- Fin transaction (tout ou rien)
COMMIT;
