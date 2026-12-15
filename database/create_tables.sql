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

CREATE TABLE salaires_journalier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE NOT NULL,
    livreur_id INT NOT NULL,
    moto_id INT NOT NULL,
    versement_jour DECIMAL(10,2) NOT NULL,
    versement_minimum DECIMAL(10,2) NOT NULL,
    taux_applique DECIMAL(5,2) NOT NULL,
    salaire DECIMAL(10,2) NOT NULL,
    calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (livreur_id) REFERENCES livreurs(id),
    FOREIGN KEY (moto_id) REFERENCES motos(id)
);

CREATE OR REPLACE VIEW v_tournees_detaillees AS
SELECT
    t.id,
    t.moto_id,
    m.immatriculation,
    m.modele,
    t.livreur_id,
    l.nom AS livreur_nom,
    l.prenom AS livreur_prenom,
    t.depot_id,
    d.nom AS depot_nom,
    t.zone_id,
    z.nom AS zone_nom,
    t.date_debut,
    t.date_fin,
    DATE(t.date_debut) AS date_jour,
    dist.km AS distance_km,
    t.recette,
    t.carburant,
    (t.recette - t.carburant) AS benefice_net
FROM tournees t
JOIN motos m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN depots d ON d.id = t.depot_id
JOIN zones z ON z.id = t.zone_id
JOIN distances dist ON dist.depot_id = t.depot_id AND dist.zone_id = t.zone_id;


CREATE OR REPLACE VIEW v_benefice_par_jour AS
SELECT
    DATE(t.date_debut) AS date_jour,
    COALESCE(SUM(t.recette), 0) AS total_recettes,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
FROM tournees t
GROUP BY DATE(t.date_debut);

CREATE OR REPLACE VIEW v_benefice_par_moto AS
SELECT
    m.id,
    m.immatriculation,
    m.modele,
    COALESCE(SUM(t.recette), 0) AS total_recettes,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
FROM motos m
LEFT JOIN tournees t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation, m.modele;