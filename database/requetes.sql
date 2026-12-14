USE cooperative;

-- 1. Liste par jour des motos et du livreur (1.a km, 1.b recette, 1.c carburant)
-- km = aller-retour (2 x distance depot-zone)
SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto,
       CONCAT(l.nom,' ',l.prenom) AS livreur,
       SUM(2 * d.km) AS km_effectues,
       SUM(t.recette) AS montant_recette,
       SUM(t.carburant) AS montant_carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN distance d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom, l.prenom
ORDER BY jour, moto;

-- 2. Benefice total par moto
SELECT m.immatriculation AS moto, COALESCE(SUM(t.recette - t.carburant),0) AS benefice
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation
ORDER BY benefice DESC;

-- 3. Benefice total par jour
SELECT DATE(date_debut) AS jour, SUM(recette - carburant) AS benefice
FROM tournee
GROUP BY DATE(date_debut)
ORDER BY jour;

-- 4. Tournee(s) la plus rentable de chaque jour (ex aequo inclus)
SELECT jour, tournee_id, moto, livreur, zone, benefice
FROM (
    SELECT DATE(t.date_debut) AS jour, t.id AS tournee_id, m.immatriculation AS moto,
           l.nom AS livreur, z.nom AS zone, t.recette - t.carburant AS benefice,
           RANK() OVER (PARTITION BY DATE(t.date_debut)
                        ORDER BY t.recette - t.carburant DESC) AS rang
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
    JOIN zone z ON z.id = t.zone_id
) x
WHERE rang = 1
ORDER BY jour;

-- 5. Motos disponibles a une date donnee
SET @d = '2026-10-13';
SELECT m.* FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.moto_id = m.id
      AND @d >= p.date_debut
      AND (p.date_fin IS NULL OR @d <= p.date_fin)
);

-- 6. Taux de panne par mois et par moto (base : 25 jours travailles par mois)
-- On compte les jours de panne hors dimanche, decoupes par mois
WITH RECURSIVE jours AS (
    SELECT id, moto_id, date_debut AS jour, COALESCE(date_fin, CURDATE()) AS fin
    FROM panne
    UNION ALL
    SELECT id, moto_id, jour + INTERVAL 1 DAY, fin FROM jours WHERE jour < fin
)
SELECT m.immatriculation AS moto, DATE_FORMAT(j.jour,'%Y-%m') AS mois,
       COUNT(DISTINCT j.jour) AS jours_panne,
       LEAST(ROUND(COUNT(DISTINCT j.jour) * 100 / 25, 2), 100) AS taux_pct
FROM jours j
JOIN moto m ON m.id = j.moto_id
WHERE DAYOFWEEK(j.jour) <> 1
GROUP BY m.id, m.immatriculation, DATE_FORMAT(j.jour,'%Y-%m')
ORDER BY mois, moto;

-- 7. Salaire journalier : parametres en vigueur A LA DATE du jour travaille
WITH versement AS (
    SELECT DATE(date_debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
    FROM tournee
    GROUP BY DATE(date_debut), moto_id, livreur_id
),
calcul AS (
    SELECT v.*,
      (SELECT montant FROM versement_minimum vm
        WHERE vm.moto_id = v.moto_id AND vm.date_application <= v.jour
        ORDER BY vm.date_application DESC LIMIT 1) AS minimum,
      (SELECT pct_haut FROM parametre_salaire
        WHERE date_application <= v.jour ORDER BY date_application DESC LIMIT 1) AS pct_haut,
      (SELECT pct_bas FROM parametre_salaire
        WHERE date_application <= v.jour ORDER BY date_application DESC LIMIT 1) AS pct_bas
    FROM versement v
)
SELECT c.jour, l.nom AS livreur, m.immatriculation AS moto, c.versement, c.minimum,
       IF(c.versement >= c.minimum, c.pct_haut, c.pct_bas) AS pct,
       ROUND(c.versement * IF(c.versement >= c.minimum, c.pct_haut, c.pct_bas) / 100, 2) AS salaire
FROM calcul c
JOIN livreur l ON l.id = c.livreur_id
JOIN moto m ON m.id = c.moto_id
ORDER BY c.jour, livreur;


SELECT m.immatriculation AS moto, COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation
ORDER BY benefice DESC;

-- 3. Benefice total par jour
SELECT DATE(date_debut) AS jour, SUM(recette - carburant) AS benefice
FROM tournee
GROUP BY DATE(date_debut)
ORDER BY jour;

-- 4. Tournee(s) la plus rentable de chaque jour (ex aequo inclus)
SELECT jour, tournee_id, moto, livreur, zone, benefice
FROM (
    SELECT DATE(t.date_debut) AS jour, t.id AS tournee_id, m.immatriculation AS moto,
           l.nom AS livreur, z.nom AS zone, t.recette - t.carburant AS benefice,
           RANK() OVER (PARTITION BY DATE(t.date_debut)
                        ORDER BY t.recette - t.carburant DESC) AS rang
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
    JOIN zone z ON z.id = t.zone_id
) x
WHERE rang = 1
ORDER BY jour;
