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

INSERT INTO parametres_salaires (pct_haut, pct_bas, date_application)
VALUES (25, 8, '2000-01-01');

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

CREATE OR REPLACE VIEW v_tournees_benefice AS
SELECT DATE(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       z.nom AS zone,
       t.recette - t.carburant AS benefice
FROM tournees t
JOIN motos m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN zones z ON z.id = t.zone_id;

CREATE OR REPLACE VIEW v_tournees_rentables AS
SELECT v.jour, v.moto, v.livreur, v.zone, v.benefice
FROM v_tournees_benefice v
WHERE v.benefice = (SELECT MAX(v2.benefice)
                    FROM v_tournees_benefice v2
                    WHERE v2.jour = v.jour);


CREATE OR REPLACE VIEW v_versement_jour AS
SELECT DATE(t.date_debut) AS jour,
       t.moto_id,
       t.livreur_id,
       SUM(t.recette) AS versement
FROM tournees t
GROUP BY DATE(t.date_debut), t.moto_id, t.livreur_id;

CREATE OR REPLACE VIEW v_versement_minimum AS
SELECT v.jour, v.moto_id, v.livreur_id, v.versement,
       (SELECT vm.montant
        FROM versements_minimums vm
        WHERE vm.moto_id = v.moto_id AND vm.date_application <= v.jour
        ORDER BY vm.date_application DESC
        LIMIT 1) AS minimum
FROM v_versement_jour v;

CREATE OR REPLACE VIEW v_versement_pct_haut AS
SELECT v.jour, v.moto_id, v.livreur_id, v.versement, v.minimum,
       (SELECT p.pct_haut
        FROM parametres_salaires p
        WHERE p.date_application <= v.jour
        ORDER BY p.date_application DESC
        LIMIT 1) AS pct_haut
FROM v_versement_minimum v;

CREATE OR REPLACE VIEW v_versement_param AS
SELECT v.jour, v.moto_id, v.livreur_id, v.versement, v.minimum, v.pct_haut,
       (SELECT p.pct_bas
        FROM parametres_salaires p
        WHERE p.date_application <= v.jour
        ORDER BY p.date_application DESC
        LIMIT 1) AS pct_bas
FROM v_versement_pct_haut v;

CREATE OR REPLACE VIEW v_salaire_jour AS
SELECT p.jour,
       l.nom AS livreur,
       m.immatriculation AS moto,
       p.versement,
       p.minimum,
       CASE WHEN p.versement >= p.minimum THEN p.pct_haut ELSE p.pct_bas END AS pct,
       ROUND(p.versement * (CASE WHEN p.versement >= p.minimum THEN p.pct_haut ELSE p.pct_bas END) / 100, 2) AS salaire
FROM v_versement_param p
JOIN livreurs l ON l.id = p.livreur_id
JOIN motos m ON m.id = p.moto_id;


CREATE OR REPLACE VIEW v_pannes_fin AS
SELECT p.moto_id,
       m.immatriculation AS moto,
       p.date_debut,
       IFNULL(p.date_fin, CURDATE()) AS date_fin
FROM pannes p
JOIN motos m ON m.id = p.moto_id;


CREATE OR REPLACE VIEW v_journal AS
SELECT DATE(t.date_debut) AS jour,
       m.immatriculation AS moto,
       CONCAT(l.nom, ' ', l.prenom) AS livreur,
       SUM(2 * d.km) AS km,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournees t
JOIN motos m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN distances d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom, l.prenom;