<?php
namespace app\models;

use PDO;

class RapportModel
{
    public function __construct(private PDO $db) {}

    public function rentables(): array
    {
        return $this->db->query(
            "SELECT jour, moto, livreur, zone, benefice FROM (
                SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto, l.nom AS livreur,
                       z.nom AS zone, t.recette - t.carburant AS benefice,
                       RANK() OVER (PARTITION BY DATE(t.date_debut)
                                    ORDER BY t.recette - t.carburant DESC) AS rang
                FROM tournee t
                JOIN moto m ON m.id = t.moto_id
                JOIN livreur l ON l.id = t.livreur_id
                JOIN zone z ON z.id = t.zone_id
             ) x WHERE rang = 1 ORDER BY jour")->fetchAll();
    }

    // Chaque jour utilise le minimum et les pourcentages en vigueur a CETTE date
    public function salaires(): array
    {
        return $this->db->query(
            "SELECT c.jour, l.nom AS livreur, m.immatriculation AS moto, c.versement, c.minimum,
                    IF(c.versement >= c.minimum, c.pct_haut, c.pct_bas) AS pct,
                    ROUND(c.versement * IF(c.versement >= c.minimum, c.pct_haut, c.pct_bas) / 100, 2) AS salaire
             FROM (
                SELECT v.*,
                  (SELECT montant FROM versement_minimum vm
                    WHERE vm.moto_id = v.moto_id AND vm.date_application <= v.jour
                    ORDER BY vm.date_application DESC LIMIT 1) AS minimum,
                  (SELECT pct_haut FROM parametre_salaire
                    WHERE date_application <= v.jour ORDER BY date_application DESC LIMIT 1) AS pct_haut,
                  (SELECT pct_bas FROM parametre_salaire
                    WHERE date_application <= v.jour ORDER BY date_application DESC LIMIT 1) AS pct_bas
                FROM (
                  SELECT DATE(date_debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
                  FROM tournee GROUP BY DATE(date_debut), moto_id, livreur_id
                ) v
             ) c
             JOIN livreur l ON l.id = c.livreur_id
             JOIN moto m ON m.id = c.moto_id
             ORDER BY c.jour, livreur")->fetchAll();
    }

    public function parametres(): array
    {
        return $this->db->query('SELECT * FROM parametre_salaire ORDER BY date_application DESC')->fetchAll();
    }

    public function ajouterParametre(float $haut, float $bas, string $date): void
    {
        $st = $this->db->prepare(
            'INSERT INTO parametre_salaire (pct_haut, pct_bas, date_application) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE pct_haut = VALUES(pct_haut), pct_bas = VALUES(pct_bas)');
        $st->execute([$haut, $bas, $date]);
    }
}
