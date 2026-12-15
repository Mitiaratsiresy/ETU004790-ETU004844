DROP DATABASE IF EXISTS cooperative;
CREATE DATABASE cooperative;
USE cooperative;

CREATE TABLE motos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(50)
);

CREATE TABLE livreurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50)
);

CREATE TABLE depots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE distances (
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    km DECIMAL(6,2) NOT NULL CHECK (km > 0),
    PRIMARY KEY (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depots(id),
    FOREIGN KEY (zone_id) REFERENCES zones(id)
);

CREATE TABLE tournees (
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
    FOREIGN KEY (moto_id) REFERENCES motos(id),
    FOREIGN KEY (livreur_id) REFERENCES livreurs(id),
    FOREIGN KEY (depot_id, zone_id) REFERENCES distances(depot_id, zone_id)
);

CREATE TABLE pannes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,              -- NULL = toujours en panne
    CHECK (date_fin IS NULL OR date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES motos(id)
);

CREATE TABLE versements_minimums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    montant DECIMAL(12,2) NOT NULL,
    date_application DATE NOT NULL,
    UNIQUE (moto_id, date_application),
    FOREIGN KEY (moto_id) REFERENCES motos(id)
);

CREATE TABLE parametres_salaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pct_haut DECIMAL(5,2) NOT NULL,  -- versement >= minimum
    pct_bas DECIMAL(5,2) NOT NULL,   -- versement < minimum
    date_application DATE NOT NULL UNIQUE
);
