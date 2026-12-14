INSERT INTO moto (id, immatriculation, modele) VALUES
(1,'1234 TAA','Honda CG125'),(2,'2345 TBA','Yamaha YBR'),(3,'3456 TCA','TVS Star'),(4,'4567 TDA','Bajaj Boxer');

INSERT INTO livreur (id, nom, prenom) VALUES
(1,'Rakoto','Jean'),(2,'Rabe','Paul'),(3,'Randria','Hery'),(4,'Rasoa','Mialy');

INSERT INTO depot (id, nom) VALUES (1,'Andraharo'),(2,'Ankorondrano'),(3,'Andranomena'),(4,'Tsarasaotra');
INSERT INTO zone (id, nom) VALUES (1,'Analakely'),(2,'Ivandry'),(3,'Itaosy'),(4,'Ambohipo');

INSERT INTO distance (depot_id, zone_id, km) VALUES
(1,1,6),(1,2,5),(1,3,8),(1,4,11),(2,1,4),(2,2,3),(2,3,10),(2,4,8);

INSERT INTO versement_minimum (moto_id, montant, date_application) VALUES
(1,40000,'2026-10-01'),(2,40000,'2026-10-01'),(3,35000,'2026-10-01'),(4,35000,'2026-10-01');

INSERT INTO parametre_salaire (pct_haut, pct_bas, date_application) VALUES (25,8,'2026-10-01');

INSERT INTO tournee (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant) VALUES
(1,1,1,1,'2026-10-05 08:00','2026-10-05 09:00',25000,4000),
(1,1,1,2,'2026-10-05 10:00','2026-10-05 11:00',22000,3500),
(2,2,2,3,'2026-10-05 08:30','2026-10-05 10:00',30000,7000),
(3,3,2,2,'2026-10-05 09:00','2026-10-05 09:40',15000,2000),
(1,1,1,4,'2026-10-06 08:00','2026-10-06 09:30',35000,8000),
(2,2,2,1,'2026-10-06 09:00','2026-10-06 10:00',18000,3000),
(4,4,1,3,'2026-10-06 14:00','2026-10-06 15:30',28000,6000),
(2,1,2,2,'2026-10-07 08:00','2026-10-07 08:45',20000,2500),
(2,1,1,1,'2026-10-07 10:00','2026-10-07 11:00',26000,4500),
(3,3,2,4,'2026-10-07 09:00','2026-10-07 10:15',32000,6000),
(1,2,1,2,'2026-11-10 08:00','2026-11-10 09:00',24000,3500),
(1,2,1,4,'2026-11-10 10:00','2026-11-10 11:30',30000,8000),
(3,3,2,1,'2026-11-10 08:00','2026-11-10 09:00',17000,3000),
(4,4,2,3,'2026-11-10 13:00','2026-11-10 14:30',27000,7000),
(2,1,1,3,'2026-11-11 08:00','2026-11-11 09:30',33000,6500),
(4,4,1,1,'2026-11-11 09:00','2026-11-11 10:00',19000,3500);

-- la 2e panne est a cheval sur octobre et novembre
INSERT INTO panne (moto_id, date_debut, date_fin) VALUES
(4,'2026-10-12','2026-10-14'),
(3,'2026-10-28','2026-11-04'),
(2,'2026-11-20','2026-11-21');
