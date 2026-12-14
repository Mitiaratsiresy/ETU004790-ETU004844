<?php

namespace app\controllers;

use Flight;

use flight\Engine;
use app\models\LivraisonModel;

class CooperativeController {

	protected Engine $app;


	public function __construct($app) {
		$this->app = $app;
	}

	// public function test() {

	//	$livraisonModel = new LivraisonModel(Flight::db());
	//	$livreurs = $livraisonModel->test();

	//	Flight::render('accueil', ['livreurs' => $livreurs]);
	//}

    public function getLivreurs() {

	    $livraisonModel = new LivraisonModel(Flight::db());
	    $livreurs = $livraisonModel->getLivreurs();

	    Flight::render('accueil', ['livreurs' => $livreurs]);
    }

/// Formulaire de tournees

    public function showForm()
    {
        $model = new LivraisonModel(Flight::db());

        Flight::render('tournee_form', [
            'motos'    => $model->getMotos(),
            'livreurs' => $model->getLivreurs(),
            'depots'   => $model->getDepots(),
            'zones'    => $model->getZones(),
        ]);
    }

    public function insertTournees() {
        $model = new LivraisonModel(Flight::db());

        if (isset($_POST['moto_id']) && $_POST['moto_id'] !== '' && isset($_POST['livreur_id']) && $_POST['livreur_id'] !== '' && isset($_POST['depot_id']) && $_POST['depot_id'] !== '' &&
            isset($_POST['zone_id']) && $_POST['zone_id'] !== '' && isset($_POST['dateDebut']) && $_POST['dateDebut'] !== '' && isset($_POST['dateFin']) && $_POST['dateFin'] !== '' &&
            isset($_POST['recette']) && $_POST['recette'] !== '' && isset($_POST['carburant']) && $_POST['carburant'] !== ''
        ) {
            $moto_id    = (int) $_POST['moto_id'];
            $livreur_id = (int) $_POST['livreur_id'];
            $depot_id   = (int) $_POST['depot_id'];
            $zone_id    = (int) $_POST['zone_id'];
            $date_debut = str_replace('T', ' ', trim($_POST['dateDebut']));
            $dateFin   = str_replace('T', ' ', trim($_POST['dateFin']));
            $recette    = (float) $_POST['recette'];
            $carburant  = (float) $_POST['carburant'];

            $model->insertTournees($moto_id, $livreur_id, $depot_id, $zone_id, $date_debut, $dateFin, $recette, $carburant);
            Flight::render('tournee_form', [
                'message' => "Insertion de la tournee reussie",
                'motos'    => $model->getMotos(),
                'livreurs' => $model->getLivreurs(),
                'depots'   => $model->getDepots(),
                'zones'    => $model->getZones(),
                ]);
        } else {
            Flight::render('tournee_form', [
                'message' => "Veuillez remplir tous les champs",
                'motos'    => $model->getMotos(),
                'livreurs' => $model->getLivreurs(),
                'depots'   => $model->getDepots(),
                'zones'    => $model->getZones(),]);
        }
    }



}

?>