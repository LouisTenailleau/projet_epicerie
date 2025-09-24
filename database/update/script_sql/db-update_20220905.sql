-- Debut transaction (tout ou rien)
START TRANSACTION;

USE _database_;


-- Add new table contrats_types

CREATE TABLE contrat_types (
  id int(10) UNSIGNED NOT NULL,
  name varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
ALTER TABLE `contrat_types`
  ADD PRIMARY KEY (`id`);

-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO contrat_types (id,name) 
VALUES (1, 'normal'), (2, 'temporaire'), (3, 'exceptionnel');


ALTER TABLE contrats
  ADD contrat_type_id int(10) UNSIGNED NOT NULL default 1,
  ADD KEY contrats_ibfk_6_idx (contrat_type_id),
  ADD CONSTRAINT contrats_ibfk_6 FOREIGN KEY (contrat_type_id) REFERENCES contrat_types (id);

-- ALTER TABLE contrats
-- ADD FOREIGN KEY (contrat_type_id)
-- REFERENCES contrat_types (id);


update contrats set contrat_type_id = 2 WHERE temporaire;

-- Fin transaction (tout ou rien)
COMMIT;
