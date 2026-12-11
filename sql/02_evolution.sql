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
    mot_de_passe VARCHAR(120)NOT NULL,
    ref_question INT(11),
    PRIMARY KEY(id_compte)

    ) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS question (
    id_question INT UNSIGNED AUTO_INCREMENT,
    question VARHAR(200) NOT NULL,
    PRIMARY KEY(id_question)
)ENGINE=InnoDB;

ALTER TABLE activite
    ADD CONSTRAINT `fk_activite_categorie` foreign key  (ref_categorie) references categorie (id_categorie),
    ADD CONSTRAINT `fk_activite_compte` foreign key  (ref_compte) references compte (id_compte);
ALTER TABLE compte
    ADD CONSTRAINT fk_compte_question FOREIGN KEY (ref_question) REFERENCES question(id_question);

INSERT INTO categorie (nom) VALUES
                                ('Jeu vidéo'),
                                ('Sport'),
                                ('Rencontre'),
                                ('Info');

UPDATE activite SET ref_categorie = 4 WHERE id = 1;
UPDATE activite SET ref_categorie = 1 WHERE id = 2;
UPDATE activite SET ref_categorie = 3 WHERE id = 3;
UPDATE activite SET ref_categorie = 2 WHERE id = 4;