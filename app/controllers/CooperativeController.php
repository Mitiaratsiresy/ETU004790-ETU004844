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

    public function showVersementMinForm(): void
        {
            $model = new LivraisonModel(Flight::db());
            $motos = $model->getMotos();

            Flight::render('versement_min_form', [
                'motos'   => $motos,
                'message' => '',
            ]);
        }

    public function saveVersementMinimum(): void {
        $model = new LivraisonModel(Flight::db());
        $motos = $model->getMotos();

        $motoId = isset($_POST['moto_id']) ? (int) $_POST['moto_id'] : 0;
        $minVal = isset($_POST['versement_minimum']) ? (float) $_POST['versement_minimum'] : -1;

        if ($motoId <= 0 || $minVal < 0) {
            Flight::render('versement_min_form', [
                'motos'   => $motos,
                'message' => 'Veuillez choisir une moto et saisir un versement minimum valide.',
            ]);
            return;
        }

        $model->updateVersementMinimum($motoId, $minVal);
        $motos = $model->getMotos();

        Flight::render('versement_min_form', [
            'motos'   => $motos,
            'message' => 'Versement minimum enregistré.',
        ]);
    }

    public function showParamSalaireForm(): void {
        $dateJour = date('Y-m-d');
        $model = new LivraisonModel(Flight::db());
        $params = $model->getParamSalairePourDate($dateJour);

        Flight::render('param_salaire_form', [
            'params'  => $params,
            'message' => '',
        ]);
    }

    public function saveParamSalaire(): void {
        $model = new LivraisonModel(Flight::db());

        $tauxNormal = isset($_POST['taux_normal']) ? (float) $_POST['taux_normal'] : -1;
        $tauxReduit = isset($_POST['taux_reduit']) ? (float) $_POST['taux_reduit'] : -1;
        $dateAppli  = isset($_POST['date_application']) ? trim((string) $_POST['date_application']) : '';

        if ($tauxNormal < 0 || $tauxReduit < 0 || $dateAppli == '') {
            $params = $model->getParamSalairePourDate(date('Y-m-d'));
            Flight::render('param_salaire_form', [
                'params'  => $params,
                'message' => 'Veuillez remplir tous les champs correctement.',
            ]);
            return;
        }

        $model->addParamSalaire($tauxNormal, $tauxReduit, $dateAppli);
        $params = $model->getParamSalairePourDate($dateAppli);

        Flight::render('param_salaire_form', [
            'params'  => $params,
            'message' => 'Nouveaux pourcentages enregistrés avec leur date d\'application.',
        ]);
    }

    public function salairesLivreurs(): void {
        $model = new LivraisonModel(Flight::db());

        if (isset($_GET['date_jour']) && trim((string) $_GET['date_jour']) !== '') {
            $dateJour = trim((string) $_GET['date_jour']);
        } else {
            $dateJour = date('Y-m-d');
        }

        if (isset($_GET['calculer']) && $_GET['calculer'] === '1') {
            $model->calculerEtEnregistrerSalairesJour($dateJour);
        }

        $salaires = $model->getSalairesEnregistres($dateJour);

        Flight::render('salaires_livreurs', [
            'date_jour' => $dateJour,
            'salaires'  => $salaires,
        ]);
    }




}

?>