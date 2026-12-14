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
}

?>