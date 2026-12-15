<?php

namespace app\models;

use Flight;

class LivraisonModel {
    private $db;

    public function __construct($db) {
        $this->db=$db;
    }

    public function getLivreurs() {
        $sql = $this->db->query("select * from livreurs");
        return $sql->fetchAll(); 
    }

    public function getMotos() {
        $sql = $this->db->query("select * from motos");
        return $sql->fetchAll();
    }

    public function getDepots() {
        $sql = $this->db->query("select * from depots");
        return $sql->fetchAll();
    }

    public function getZones() {
        $sql = $this->db->query("select * from zones");
        return $sql->fetchAll();
    }

    public function insertTournees($moto_id, $livreur_id, $depot_id, $zone_id, $date_debut, $date_fin, $recette, $carburant) {
        $sql = "insert into tournees (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant) values (%d, %d, %d, %d, '%s', '%s', %d, %d)";
        $sql = sprintf($sql, $moto_id, $livreur_id, $depot_id, $zone_id, $date_debut, $date_fin, $recette, $carburant);
        $st = $this->db->query($sql);
    }

    public function updateVersementMinimum(int $moto_id, float $versement_minimum): bool {
        $sql = "INSERT INTO versements_minimums (moto_id, montant, date_application)
                VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$moto_id, $versement_minimum, date('Y-m-d')]);
    }

    public function addParamSalaire(float $taux_normal, float $taux_reduit, string $date_application): bool {
        $sql = "INSERT INTO parametres_salaires (pct_haut, pct_bas, date_application)
                VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$taux_normal, $taux_reduit, $date_application]);
    }

    public function getParamSalairePourDate(string $date_jour): array {
        $sql = "SELECT pct_haut AS taux_normal, pct_bas AS taux_reduit
                FROM parametres_salaires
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
                FROM salaires_journalier sj
                JOIN livreurs l ON l.id = sj.livreur_id
                JOIN motos m ON m.id = sj.moto_id
                WHERE sj.date_jour = ?
                ORDER BY l.nom ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date_jour]);
        return $stmt->fetchAll();
    }

    public function calculerEtEnregistrerSalairesJour(string $date_jour): array {
        $sql = "SELECT t.livreur_id, l.nom AS livreur_nom, t.moto_id, m.modele, m.immatriculation,
                    COALESCE((
                        SELECT vm.montant
                        FROM versements_minimums vm
                        WHERE vm.moto_id = t.moto_id
                        AND vm.date_application <= ?
                        ORDER BY vm.date_application DESC, vm.id DESC
                        LIMIT 1
                    ), 0) AS versement_minimum,
                    COALESCE(SUM(t.recette), 0) AS versement_jour
                FROM tournees t
                JOIN livreurs l ON l.id = t.livreur_id
                JOIN motos m ON m.id = t.moto_id
                WHERE DATE(t.date_debut) = ?
                GROUP BY t.livreur_id, l.nom, t.moto_id, m.modele, m.immatriculation";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date_jour, $date_jour]);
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
        $stmt = $this->db->query(
            "SELECT id, immatriculation, modele, total_recettes, total_carburant, benefice_net
            FROM v_benefice_par_moto
            ORDER BY immatriculation ASC"
        );
        return $stmt->fetchAll();
    }

    public function getBeneficeParJour(): array {
        $stmt = $this->db->query(
            "SELECT date_jour, total_recettes, total_carburant, benefice_net
            FROM v_benefice_par_jour
            ORDER BY date_jour DESC"
        );
        return $stmt->fetchAll();
    }


}

?>