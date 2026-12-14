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

	public function test() {

		$livraisonModel = new LivraisonModel(Flight::db());
		$livreurs = $livraisonModel->test();

		Flight::render('accueil', ['livreurs' => $livreurs]);
	}

}

?>