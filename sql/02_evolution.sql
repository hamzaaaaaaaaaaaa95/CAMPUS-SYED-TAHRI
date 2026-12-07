CREATE TABLE IF NOT EXISTS categorie (
                                         id_categorie INT UNSIGNED AUTO_INCREMENT,
                                         categorie VARCHAR(120) NOT NULL,
    PRIMARY KEY(id_categorie)
    ) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inscription (
                                           ref_activite INT UNSIGNED,
                                           ref_compte INT UNSIGNED,
                                           date_operation date NOT NULL,
                                           PRIMARY KEY(ref_activite,ref_compte)
    ) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS compte (
                                      id_compte INT UNSIGNED AUTO_INCREMENT,
                                      nom VARCHAR(120) NOT NULL,
    prenom VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    PRIMARY KEY(id_compte)

    ) ENGINE=InnoDB;

ALTER TABLE activite
    ADD CONSTRAINT `fk_activite_categorie` foreign key  (ref_categorie) references categorie (id_categorie),
    ADD CONSTRAINT `fk_activite_compte` foreign key  (ref_compte) references compte (id_compte);