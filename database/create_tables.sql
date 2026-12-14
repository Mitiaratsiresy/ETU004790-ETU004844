-- Cooperative de livraison a moto (MySQL 8 / MariaDB)
DROP DATABASE IF EXISTS cooperative;
CREATE DATABASE cooperative CHARACTER SET utf8mb4;
USE cooperative;

CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(50)
);

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50)
);

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE zone (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- km d'un ALLER, connu a l'avance pour chaque couple (depot, zone)
CREATE TABLE distance (
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    km DECIMAL(6,2) NOT NULL CHECK (km > 0),
    PRIMARY KEY (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL CHECK (recette >= 0),
    carburant DECIMAL(12,2) NOT NULL CHECK (carburant >= 0),
    CHECK (date_fin > date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    FOREIGN KEY (depot_id, zone_id) REFERENCES distance(depot_id, zone_id)
);

CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,              -- NULL = toujours en panne
    CHECK (date_fin IS NULL OR date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

-- Historiques : on AJOUTE une ligne, on ne modifie jamais les anciennes
CREATE TABLE versement_minimum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    montant DECIMAL(12,2) NOT NULL,
    date_application DATE NOT NULL,
    UNIQUE (moto_id, date_application),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE parametre_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pct_haut DECIMAL(5,2) NOT NULL,  -- versement >= minimum
    pct_bas DECIMAL(5,2) NOT NULL,   -- versement < minimum
    date_application DATE NOT NULL UNIQUE
);

