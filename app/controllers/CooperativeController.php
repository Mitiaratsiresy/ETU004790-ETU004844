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



}

?>