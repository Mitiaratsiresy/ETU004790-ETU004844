<?php

namespace app\models;

use Flight;

class LivraisonModel {
    private $db;

    public function __construct($db) {
        $this->db=$db;
    }

    public function getLivreurs() {
        $sql = $this->db->query("select * from livreur");
        return $sql->fetchAll(); 
    }

    public function getMotos() {
        $sql = $this->db->query("select * from moto");
        return $sql->fetchAll();
    }

    public function getDepots() {
        $sql = $this->db->query("select * from depot");
        return $sql->fetchAll();
    }

    public function getZones() {
        $sql = $this->db->query("select * from zone");
        return $sql->fetchAll();
    }

    public function insertTournees($moto_id, $livreur_id, $depot_id, $zone_id, $date_debut, $date_fin, $recette, $carburant) {
        $sql = "insert into tournee (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant) values (%d, %d, %d, %d, '%s', '%s', %d, %d)";
        $sql = sprintf($sql, $moto_id, $livreur_id, $depot_id, $zone_id, $date_debut, $date_fin, $recette, $carburant);
        $st = $this->db->query($sql);
    }

    public function updateVersementMinimum(int $moto_id, float $versement_minimum): bool {
        $sql = "UPDATE moto SET versement_minimum = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$versement_minimum, $moto_id]);
    }

    public function addParamSalaire(float $taux_normal, float $taux_reduit, string $date_application): bool {
        $sql = "INSERT INTO param_salaire (taux_normal, taux_reduit, date_application)
                VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$taux_normal, $taux_reduit, $date_application]);
    }

    public function getParamSalairePourDate(string $date_jour): array {
        $sql = "SELECT *
                FROM param_salaire
                WHERE date_application <= ?
                ORDER BY date_application DESC, id DESC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date_jour]);
        $row = $stmt->fetch();

        if ($row === false) {
            return ['taux_normal' => 25.00, 'taux_reduit' => 8.00];
        }

        return $row;
    }

    public function getSalairesEnregistres(string $date_jour): array {
        $sql = "SELECT
                    sj.*,
                    l.nom AS livreur_nom,
                    m.modele,
                    m.immatriculation
                FROM salaire_journalier sj
                JOIN livreur l ON l.id = sj.livreur_id
                JOIN moto m ON m.id = sj.moto_id
                WHERE sj.date_jour = ?
                ORDER BY l.nom ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date_jour]);
        return $stmt->fetchAll();
    }

    public function calculerEtEnregistrerSalairesJour(string $date_jour): array
    {
        $sql = "SELECT t.livreur_id, l.nom AS livreur_nom, t.moto_id, m.modele, m.immatriculation,
                    m.versement_minimum, COALESCE(SUM(t.recette), 0) AS versement_jour
                FROM tournee t
                JOIN livreur l ON l.id = t.livreur_id
                JOIN moto m ON m.id = t.moto_id
                WHERE DATE(t.date_debut) = ?
                GROUP BY t.livreur_id, l.nom, t.moto_id, m.modele, m.immatriculation, m.versement_minimum";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date_jour]);
        $lignes = $stmt->fetchAll();

        $params = $this->getParamSalairePourDate($date_jour);

        $del = $this->db->prepare("DELETE FROM salaire_journalier WHERE date_jour = ?");
        $del->execute([$date_jour]);

        $ins = $this->db->prepare(
            "INSERT INTO salaire_journalier (date_jour, livreur_id, moto_id, versement_jour, versement_minimum, taux_applique, salaire)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $resultats = [];

        foreach ($lignes as $row) {
            $versement = (float) $row['versement_jour'];
            $minimum   = (float) $row['versement_minimum'];

            if ($versement >= $minimum) {
                $taux = (float) $params['taux_normal'];
            } else {
                $taux = (float) $params['taux_reduit'];
            }

            $salaire = round($versement * ($taux / 100), 2);

            $ins->execute([
                $date_jour,
                (int) $row['livreur_id'],
                (int) $row['moto_id'],
                $versement,
                $minimum,
                $taux,
                $salaire,
            ]);

            $row['taux_applique'] = $taux;
            $row['salaire']       = $salaire;
            $resultats[]          = $row;
        }

        return $resultats;
    }

    public function getBeneficeParMoto(): array {
        $sql = "SELECT
                    m.id,
                    m.immatriculation,
                    m.modele,
                    COALESCE(SUM(t.recette), 0) AS total_recettes,
                    COALESCE(SUM(t.carburant), 0) AS total_carburant,
                    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
                FROM moto m
                LEFT JOIN tournee t ON t.moto_id = m.id
                GROUP BY m.id, m.immatriculation, m.modele
                ORDER BY m.immatriculation ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBeneficeParJour(): array {
        $sql = "SELECT
                    DATE(t.date_debut) AS date_jour,
                    COALESCE(SUM(t.recette), 0) AS total_recettes,
                    COALESCE(SUM(t.carburant), 0) AS total_carburant,
                    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_net
                FROM tournee t
                GROUP BY DATE(t.date_debut)
                ORDER BY date_jour DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }


}

?>