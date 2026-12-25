
DROP DATABASE IF EXISTS agence_voyages;
CREATE DATABASE agence_voyages CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agence_voyages;



-- 1. Les destinations (je la crée en premier)
CREATE TABLE destinations (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom     VARCHAR(50) NOT NULL UNIQUE,
    region  VARCHAR(80) NOT NULL,
    paysage VARCHAR(20) NOT NULL,         -- desert, mer, montagne ou ville
    image   VARCHAR(100) NOT NULL         -- la photo, dans le dossier images/
);

-- 2. Les voyages : une destination a plusieurs voyages (relation 1-N)
CREATE TABLE voyages (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre          VARCHAR(150) NOT NULL,
    description    TEXT NOT NULL,
    destination_id INT UNSIGNED NOT NULL,
    date_depart    DATE NOT NULL,
    duree          INT UNSIGNED NOT NULL,           -- en jours
    prix           DECIMAL(8,2) NOT NULL,           -- prix pour une personne
    places         INT UNSIGNED NOT NULL,           -- nombre total de places
    difficulte     VARCHAR(20) NOT NULL DEFAULT 'facile',
    repas_inclus   BOOLEAN NOT NULL DEFAULT FALSE,
    date_ajout     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

-- 3. Les utilisateurs (client ou admin)
CREATE TABLE utilisateurs (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(50) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,   /* ici le Unique pour eviter le 2 email de simulaire*/
    mot_de_passe     VARCHAR(255) NOT NULL,          -- je garde le hash, pas le vrai mot de passe
    role             ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 4. Les réservations : un voyage a plusieurs réservations (relation 1-N)
CREATE TABLE reservations (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    voyage_id        INT UNSIGNED NOT NULL,
    nom              VARCHAR(50) NOT NULL,
    email            VARCHAR(150) NOT NULL,
    telephone        VARCHAR(20),                   -- facultatif, donc NULL possible
    nb_personnes     INT UNSIGNED NOT NULL,
    -- je garde le prix total car le prix du voyage peut changer
    prix_total       DECIMAL(10,2) NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id   INT UNSIGNED NULL,             -- le compte du client
    FOREIGN KEY (voyage_id) REFERENCES voyages(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);



INSERT INTO destinations (nom, region, paysage, image) VALUES
    ('Merzouga',    'Drâa-Tafilalet',            'desert', 'merzouga.jpg'),
    ('Chefchaouen', 'Tanger-Tétouan-Al Hoceïma', 'montagne', 'chefchaouen.jpg'),
    ('Essaouira',   'Marrakech-Safi',            'mer', 'essaouira.jpg'),
    ('Ouzoud',      'Béni Mellal-Khénifra',      'montagne', 'ouzoud.jpg'),
    ('Fès',         'Fès-Meknès',                'ville', 'fes.jpg'),
    ('Dakhla',      'Dakhla-Oued Ed-Dahab',      'mer', 'dakhla.jpg'),
    ('Imlil',       'Marrakech-Safi',            'montagne', 'imlil.jpg');

INSERT INTO voyages (titre, description, destination_id, date_depart, duree, prix, places, difficulte, repas_inclus) VALUES
    ('Nuit sous les étoiles à Merzouga',
     'Balade à dos de dromadaire dans les dunes de l''erg Chebbi, coucher de soleil et nuit en bivouac. Le lendemain, petit déjeuner au camp puis visite du village de Khamlia.',
     1, '2027-02-12', 3, 1450.00, 16, 'facile', TRUE),
    ('Grande traversée du désert',
     'Cinq jours de marche entre les dunes et les plateaux de pierre, avec un guide local. Les bagages sont portés par les dromadaires.',
     1, '2027-03-19', 5, 2900.00, 10, 'difficile', TRUE),
    ('Week-end dans la ville bleue',
     'Découverte de la médina de Chefchaouen, de la place Outa el Hammam et de la source Ras el Maa. Temps libre pour les photos et les achats.',
     2, '2027-01-23', 2, 690.00, 20, 'facile', FALSE),
    ('Randonnée au pont de Dieu',
     'Marche dans la vallée d''Akchour jusqu''au pont de Dieu, une arche naturelle au-dessus de la rivière. Prévoir de bonnes chaussures.',
     2, '2027-04-10', 2, 780.00, 12, 'moyen', FALSE),
    ('Essaouira, vent et musique',
     'Visite des remparts et du port, dégustation de poisson grillé et soirée de musique gnaoua.',
     3, '2027-02-27', 2, 720.00, 18, 'facile', FALSE),
    ('Initiation au surf à Sidi Kaouki',
     'Deux séances de surf avec un moniteur sur la plage de Sidi Kaouki. Planche et combinaison fournies.',
     3, '2027-05-07', 3, 1350.00, 8, 'moyen', FALSE),
    ('Journée aux cascades d''Ouzoud',
     'Descente jusqu''au pied des cascades, tour en barque et déjeuner au bord de l''eau. On croise souvent des singes magots sur le chemin.',
     4, '2027-01-16', 1, 290.00, 25, 'facile', TRUE),
    ('Fès, la médina et ses artisans',
     'Visite de la médina avec un guide : les tanneries, la médersa Bou Inania et les ateliers de poterie.',
     5, '2027-03-06', 2, 850.00, 15, 'facile', FALSE),
    ('Cuisine et traditions à Fès',
     'Marché le matin, cours de cuisine l''après-midi et dîner dans un riad avec les plats préparés ensemble.',
     5, '2027-04-24', 2, 980.00, 8, 'facile', TRUE),
    ('Lagune de Dakhla',
     'Une semaine entre désert et océan : dune blanche, île du Dragon, dégustation d''huîtres et observation des flamants roses. Vol intérieur compris.',
     6, '2027-04-02', 7, 5400.00, 12, 'facile', TRUE),
    ('Ascension du Toubkal',
     'Montée au plus haut sommet d''Afrique du Nord (4 167 m) avec un guide de montagne et une nuit au refuge. Bonne condition physique obligatoire.',
     7, '2027-06-11', 3, 1900.00, 10, 'difficile', TRUE),
    ('Villages berbères d''Imlil',
     'Petite marche entre les villages de la vallée, thé chez l''habitant et vue sur le Toubkal.',
     7, '2027-03-27', 1, 350.00, 20, 'moyen', TRUE),
    ('Automne à Ouzoud',
     'Journée aux cascades et cueillette des olives avec les habitants du village.',
     4, '2026-11-14', 1, 310.00, 20, 'facile', TRUE);

-- prix_total = prix x personnes, moins 5 % dès 4 personnes et 10 % dès 6 personnes
INSERT INTO reservations (voyage_id, nom, email, telephone, nb_personnes, prix_total, date_reservation) VALUES
    (1,  'Sara Alami',      'sara.alami@example.com',      '0600000001', 2, 2900.00, '2026-11-20 10:15:00'),
    (1,  'Omar Bennani',    'omar.bennani@example.com',    NULL,         4, 5510.00, '2026-11-25 18:40:00'),
    (3,  'Imane Chraibi',   'imane.chraibi@example.com',   '0600000002', 3, 2070.00, '2026-11-28 09:05:00'),
    (6,  'Yassine Darif',   'yassine.darif@example.com',   '0600000003', 6, 7290.00, '2026-12-01 14:30:00'),
    (7,  'Rania El Fassi',  'rania.elfassi@example.com',   NULL,         5, 1377.50, '2026-12-02 11:00:00'),
    (9,  'Mehdi Fikri',     'mehdi.fikri@example.com',     '0600000004', 4, 3724.00, '2026-12-03 16:20:00'),
    (9,  'Salma Ghazi',     'salma.ghazi@example.com',     '0600000005', 4, 3724.00, '2026-12-04 12:45:00'),
    (10, 'Adam Hamdi',      'adam.hamdi@example.com',      NULL,         2, 10800.00, '2026-12-05 20:10:00'),
    (11, 'Nour Idrissi',    'nour.idrissi@example.com',    '0600000006', 1, 1900.00, '2026-12-07 08:55:00'),
    (13, 'Hajar Berrada',   'hajar.berrada@example.com',   '0600000007', 3, 930.00,  '2026-11-02 17:25:00');

-- Les comptes de test
-- Compte administrateur
-- (j'ai fait le hash avec password_hash)
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
    ('Administrateur', 'admin@example.com',
     '$2y$12$fj2zsKk5GRJlH3ARzxM0HuGu8NQZcfXhVmRYk/VdFyDabUhQTGZSi', 'admin');

-- Compte client
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
    ('Sara Alami', 'sara.alami@example.com',
     '$2y$12$D9d/KPgKSznTm7IEuozMU.w27aJ/r1jUSgFy2PntWJv7hPJuoiMty', 'client');

-- je relie la réservation de Sara à son compte
UPDATE reservations SET utilisateur_id = 2 WHERE email = 'sara.alami@example.com';

