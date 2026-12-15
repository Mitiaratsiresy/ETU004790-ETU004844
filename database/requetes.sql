USE cooperative;

-- 1. Liste par jour des motos et du livreur correspondant (1.a km, 1.b recette, 1.c carburant)
SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto,
       CONCAT(l.nom,' ',l.prenom) AS livreur,
       SUM(2 * d.km) AS km_effectues,
       SUM(t.recette) AS montant_recette,
       SUM(t.carburant) AS montant_carburant
FROM tournees t
JOIN motos m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN distances d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom, l.prenom
ORDER BY jour, moto;

-- 2. Total du montant benefice par moto, avec benefice = recette − carburant
SELECT
    m.id,
    m.immatriculation,
    m.modele,
    COALESCE(SUM(t.recette), 0) AS total_recettes,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
FROM motos m
LEFT JOIN tournees t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation, m.modele
ORDER BY m.immatriculation ASC

-- 3. Total du montant bénefice par jour
SELECT
    DATE(t.date_debut) AS date_jour,
    COALESCE(SUM(t.recette), 0) AS total_recettes,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
FROM tournees t
GROUP BY DATE(t.date_debut)
ORDER BY date_jour DESC

-- 4. Tournees les plus rentables par jour 
SELECT jour, tournee_id, moto, livreur, zone, benefice
FROM (
    SELECT DATE(t.date_debut) AS jour, t.id AS tournee_id, m.immatriculation AS moto,
           l.nom AS livreur, z.nom AS zone, t.recette - t.carburant AS benefice,
           RANK() OVER (PARTITION BY DATE(t.date_debut)
                        ORDER BY t.recette - t.carburant DESC) AS rang
    FROM tournees t
    JOIN motos m ON m.id = t.moto_id
    JOIN livreurs l ON l.id = t.livreur_id
    JOIN zones z ON z.id = t.zone_id
) x
WHERE rang = 1
ORDER BY jour;
