-- Script de création de la base de données Touche pas au klaxon.

-- Création de la base de données.
CREATE DATABaSE if not exists touche_pas_au_klaxon;

-- Sélection de la base de données.
USE touche_pas_au_klaxon; 

-- Création de la table des agences de l'entreprise.
CREATE TABLE agence (
    id_agence INT PRIMARY KEY AUTO_INCREMENT,
    ville VARCHAR(70) NOT NULL UNIQUE
);

-- Création de la table des employés et gestion de leurs rôles.
CREATE TABLE employe (
    id_employe INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL, 
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('employe', 'admin') NOT NULL
);

-- Création de la table des trajets de covoiturage.
CREATE TABLE trajet (
    id_trajet INT PRIMARY KEY AUTO_INCREMENT,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    nb_places_total TINYINT NOT NULL,
    nb_places_disponibles TINYINT NOT NULL,
    id_employe INT NOT NULL,
    id_agence_depart INT NOT NULL, 
    id_agence_arrivee INT NOT NULL,

-- Relations entre les trajets, les employés et les agences.
    FOREIGN KEY (id_employe) REFERENCES employe(id_employe),
    FOREIGN KEY (id_agence_depart) REFERENCES agence(id_agence),
    FOREIGN KEY (id_agence_arrivee) REFERENCES agence(id_agence),

-- Contraintes permettant de garantir la cohérence des trajets.
    CHECK (nb_places_disponibles >=0),
    CHECK (nb_places_total >= 1),
    CHECK (nb_places_disponibles <= nb_places_total),
    CHECK (date_heure_arrivee > date_heure_depart),
    CHECK (id_agence_depart <> id_agence_arrivee)
);

-- Création de la table des réservations de covoiturage.
CREATE TABLE reservation (
    id_reservation INT PRIMARY KEY AUTO_INCREMENT,
    id_trajet INT NOT NULL,
    id_employe INT NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Un employé ne peut réserver qu'une seule fois le même trajet.
    UNIQUE KEY reservation_unique (id_trajet, id_employe),

    -- Relations entre les réservations, les trajets et les employés.
    FOREIGN KEY (id_trajet) REFERENCES trajet(id_trajet)
        ON DELETE CASCADE,
    FOREIGN KEY (id_employe) REFERENCES employe(id_employe)
        ON DELETE CASCADE
);