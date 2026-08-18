CREATE TABLE utilisateur (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    mdp_hash        VARCHAR(255) NOT NULL,
    role            VARCHAR(20) NOT NULL DEFAULT 'client',   
    email_verifie   TINYINT(1) NOT NULL DEFAULT 0,
    token_verif     VARCHAR(255),
    jetons          INT NOT NULL DEFAULT 0,
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE attraction (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(150) NOT NULL,
    description     TEXT,
    type            VARCHAR(50) NOT NULL,
    age_min         INT NOT NULL DEFAULT 0,
    places_dispo    INT NOT NULL DEFAULT 0,
    statut          VARCHAR(20) NOT NULL DEFAULT 'ouverte',  
    image           VARCHAR(255),
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE plage_horaire (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    jour_semaine        VARCHAR(20) NOT NULL,
    heure_debut         TIME NOT NULL,
    heure_fin           TIME NOT NULL,
    capacite_max        INT NOT NULL,
    places_restantes    INT NOT null,
    attraction_id INT not null references attraction (id )
);


CREATE TABLE reservation (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    date_reservation    DATE NOT NULL,
    statut              VARCHAR(20) NOT NULL DEFAULT 'confirmee',
    date_creation       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id      INT NOT null references utilisateur (id),     
    attraction_id       INT NOT null references attraction (id),     
    plage_id            INT NOT null references plage(id)   
);


CREATE TABLE participant (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    age                 INT NOT null,
    reservation_id      INT NOT null references reservation(id),     
);


CREATE TABLE lot (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(150) NOT NULL,
    nb_tickets      INT NOT NULL,
    prix            DECIMAL(8,2) NOT NULL,
    promo_active    TINYINT(1) NOT NULL DEFAULT 0,
    date_debut      DATE,
    date_fin        DATE
);


CREATE TABLE ticket (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(50) NOT NULL,
    utilise         TINYINT(1) NOT NULL DEFAULT 0,
    date_achat      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id  INT NOT null references utilisateur (id),         
    lot_id          INT references lot(id),                  
    attraction_id   INT references attraction(id)                
);


CREATE TABLE avis (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    note                TINYINT NOT NULL,
    message             TEXT,
    statut_moderation   VARCHAR(20) NOT NULL DEFAULT 'en_attente',
    date_creation       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id      INT NOT null references utilisateur (id),   
    attraction_id       INT NOT null references attraction (id)
);

-CREATE TABLE forum_sujet (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titre           VARCHAR(200) NOT NULL,
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     utilisateur_id  INT NOT null references utilisateur(id)      
);

CREATE TABLE forum_message (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    contenu         TEXT NOT NULL,
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    sujet_id        INT NOT null references forum_sujet(id),         
    utilisateur_id  INT NOT null references utilisateur (id)        
);


CREATE TABLE communaute (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(150) NOT NULL,
    description     TEXT,
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    createur_id     INT NOT null references utilisateur(id)       
);

CREATE TABLE communaute_membre (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    date_adhesion   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     communaute_id   INT NOT null references communaute(id),         
    utilisateur_id  INT NOT null references utilisateur(id) 
);

CREATE TABLE communaute_sortie (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titre           VARCHAR(150) NOT NULL,
    date_sortie     DATE NOT NULL,
    nb_places_max   INT NOT null,
    communaute_id   INT NOT null references communaute(id),         
    attraction_id   INT references attraction (id)                
);

CREATE TABLE communaute_sortie_inscrit (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    date_inscription    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    sortie_id           INT NOT null references communaute_sortie (id),     
    utilisateur_id      INT NOT null references  utilisateur (id),     
);

CREATE TABLE communaute_vote (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    activite_proposee   VARCHAR(200) NOT NULL,
    date_creation       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    communaute_id       INT NOT null references communaute (id),     
    utilisateur_id      INT NOT null references utilisateur (id)  
);
CREATE TABLE communaute_vote_choix (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    vote_id         INT NOT null references communaute_vote(id),         
    utilisateur_id  INT NOT NULL references utilisateur(id)     
);


CREATE TABLE newsletter_abonne (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    email               VARCHAR(150) NOT NULL, 
    date_inscription    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id      INT references utilisateur (id) 
);

CREATE TABLE concours (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(150) NOT NULL,
    date_debut  DATE NOT NULL,
    date_fin    DATE NOT NULL,
    statut      VARCHAR(20) NOT NULL DEFAULT 'en_cours'
);

CREATE TABLE concours_photo (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    url_image       VARCHAR(255) NOT NULL,
    nb_votes        INT NOT NULL DEFAULT 0,
    gagnant         TINYINT(1) NOT NULL DEFAULT 0,
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    concours_id     INT NOT null references concours(id),         
    utilisateur_id  INT NOT NULL references utilisateur(id)        
);
alter table utilisateur add column mobile INT 
alter table utilisateur add column token  VARCHAR(32)
alter table utilisateur modify  token  VARCHAR(255)
UPDATE utilisateur SET email_verifie = 1 WHERE email = 'sheilamatch14@gmail.com';
delete from utilisateur where email="xxxwest43@gmail.com";
delete from utilisateur where email="laetifo2@gmail.com";
alter table utilisateur modify  mobile VARCHAR(255)
INSERT INTO attraction (nom, description, type, age_min, places_dispo, statut, image, date_creation)
VALUES ('Montagne Russe Infernale', 'Une attraction à sensations fortes avec des loopings vertigineux.', 'Sensations fortes', 12, 20, 'actif', 'montagne_russe.jpg', NOW());
INSERT INTO attraction (nom, description, type, age_min, places_dispo, statut, image, date_creation)
VALUES ('Le Château Hanté', 'Une visite terrifiante dans un manoir rempli de mystères.', 'Horreur', 10, 15, 'actif', 'chateau_hante.jpg', NOW());
INSERT INTO attraction (nom, description, type, age_min, places_dispo, statut, image, date_creation)
VALUES ('Carrousel Enchanté', 'Un manège magique pour toute la famille.', 'Famille', 0, 30, 'actif', 'carrousel.jpg', NOW());
alter table reservation add column nombre_personnes INT;
INSERT INTO plage_horaire 
(jour_semaine, heure_debut, heure_fin, capacite_max, places_restantes, attraction_id)
VALUES
('lundi', '10:00', '11:00', 30, 30, 3),
('lundi', '14:00', '15:00', 30, 30, 3),
('mercredi', '10:00', '11:00', 20, 20, 3),
('samedi', '16:00', '17:00', 40, 40, 3);
insert into utilisateur (id
nom,
prenom,
email,
mdp_hash,
role,
email_verifie,
token_verif,
jetons,
date_creation,
mobile,
token) values() ;
INSERT INTO utilisateur
(
nom,
prenom,
email,
mdp_hash,
role,
email_verifie,
token_verif,
jetons,
date_creation,
mobile,
token
)

VALUES
(
'Admin',
'WonderLand',
'parcattraction0@gmail.com',
'$2y$10$KBcugIBOu21byuw8JZmF2OeUNFvsOS2HOU6H7bKslCmv.bYHua.ou',
'admin',
1,
NULL,
0,
NOW(),
'0622532269',
NULL
);