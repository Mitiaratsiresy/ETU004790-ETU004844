<?php

namespace app\models;

use Flight;

class LivraisonModel {
    private $db;

    public function __construct($db) {
        $this->db=$db;
    }

    public function test() {
        $sql = $this->db->query("select * from livreur");
        return $sql->fetchAll(); 
    }
}

?>