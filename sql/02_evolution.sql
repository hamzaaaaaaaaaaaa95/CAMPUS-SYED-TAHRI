DROP DATABASE IF EXISTS activite;
CREATE DATABASE activite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE activite;

CREATE TABLE question (
                          id_question INT UNSIGNED AUTO_INCREMENT,
                          question VARCHAR(200) NOT NULL,
                          PRIMARY KEY (id_question)
) ENGINE=InnoDB;

CREATE TABLE compte (
                        id_compte INT UNSIGNED AUTO_INCREMENT,
                        nom VARCHAR(120) NOT NULL,
                        prenom VARCHAR(120) NOT NULL,
                        email VARCHAR(120) NOT NULL,
                        mot_de_passe VARCHAR(255) NOT NULL,
                        ref_question INT UNSIGNED NULL,
                        reponse_question VARCHAR(255) NULL,
                        PRIMARY KEY (id_compte),
                        CONSTRAINT fk_compte_question FOREIGN KEY (ref_question) REFERENCES question (id_question)
) ENGINE=InnoDB;

CREATE TABLE categorie (
                           id_categorie INT UNSIGNED AUTO_INCREMENT,
                           categorie VARCHAR(120) NOT NULL,
                           PRIMARY KEY (id_categorie)
) ENGINE=InnoDB;

CREATE TABLE activite (
                          id INT UNSIGNED AUTO_INCREMENT,
                          titre VARCHAR(120) NOT NULL,
                          description TEXT NOT NULL,
                          date_activite DATETIME NOT NULL,
                          lieu VARCHAR(120) NOT NULL,
                          capacite INT UNSIGNED NOT NULL,
                          ref_categorie INT UNSIGNED NULL,
                          ref_compte INT UNSIGNED NOT NULL,
                          PRIMARY KEY (id),
                          CONSTRAINT fk_activite_categorie FOREIGN KEY (ref_categorie) REFERENCES categorie (id_categorie),
                          CONSTRAINT fk_activite_compte FOREIGN KEY (ref_compte) REFERENCES compte (id_compte)
) ENGINE=InnoDB;

CREATE TABLE inscription (
                             ref_activite INT UNSIGNED,
                             ref_compte INT UNSIGNED,
                             date_operation DATE NOT NULL,
                             PRIMARY KEY (ref_activite, ref_compte),
                             CONSTRAINT fk_inscription_activite FOREIGN KEY (ref_activite) REFERENCES activite (id),
                             CONSTRAINT fk_inscription_compte FOREIGN KEY (ref_compte) REFERENCES compte (id_compte)
) ENGINE=InnoDB;

-- Données
INSERT INTO categorie (categorie) VALUES ('Jeu vidéo'), ('Sport'), ('Rencontre'), ('Info');

INSERT INTO question (question) VALUES
                                    ('Quel est le nom de votre premier animal de compagnie ?'),
                                    ('Quel est le nom de jeune fille de votre mère ?'),
                                    ('Dans quelle ville êtes-vous né(e) ?'),
                                    ('Quel est le prénom de votre meilleur(e) ami(e) d''enfance ?'),
                                    ('Quel était le nom de votre école primaire ?'),
                                    ('Quel est le nom de votre professeur préféré ?'),
                                    ('Quelle est votre destination de vacances préférée ?'),
                                    ('Quel est le modèle de votre première voiture ou de votre premier vélo ?'),
                                    ('Quel est votre plat préféré ?'),
                                    ('Quel est le titre de votre film préféré ?');

-- Compte de test (doit exister avant les activités)
INSERT INTO compte (id_compte, nom, prenom, email, mot_de_passe, ref_question, reponse_question)
VALUES (1, 'Test', 'Compte', 'test@campus.fr', 'a_remplacer', NULL, NULL);

INSERT INTO activite (id, titre, description, date_activite, lieu, capacite, ref_categorie, ref_compte) VALUES
                                                                                                            (1, 'Atelier réparation', 'Diagnostiquez une panne simple.', TIMESTAMP(CURRENT_DATE + INTERVAL 7 DAY, '14:00:00'), 'Salle B12', 12, 4, 1),
                                                                                                            (2, 'Découverte du jeu vidéo', 'Créez un niveau jouable en équipe.', TIMESTAMP(CURRENT_DATE + INTERVAL 10 DAY, '16:30:00'), 'Salle informatique', 16, 1, 1),
                                                                                                            (3, 'Rencontre avec des anciens', 'Échangez sur les métiers après le BTS.', TIMESTAMP(CURRENT_DATE + INTERVAL 15 DAY, '17:00:00'), 'Auditorium', 30, 3, 1),
                                                                                                            (4, 'Tournoi du campus', 'Activité passée pour tester le filtre de dates.', TIMESTAMP(CURRENT_DATE - INTERVAL 2 DAY, '15:00:00'), 'Gymnase', 24, 2, 1);