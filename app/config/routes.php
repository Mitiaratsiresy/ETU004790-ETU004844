<?php

use app\controllers\CooperativeController;
use app\controllers\PanneController;
use app\controllers\RapportController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

if (empty($app) === true) {
    $app = Flight::app();
}

// Connexion MySQL (XAMPP)
Flight::register('mysql', PDO::class, [
    'mysql:unix_socket=/opt/lampp/var/mysql/mysql.sock;dbname=cooperative;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC],
]);

$router = $app->router();

// --- TES ROUTES EXISTANTES (inchangées) ---
$router->group('', function(Router $router) use ($app) {

    // $router->get('/', function() use ($app) {
    //  $app->render('accueil', [ 'message' => 'Bienvenue sur notre site' ]);
    // });

    Flight::route('GET /', [ CooperativeController::class, 'getLivreurs']);
    Flight::route('GET /form', [ CooperativeController::class, 'showForm']);
    Flight::route('POST /tournees', [ CooperativeController::class, 'insertTournees']);
    
});

// --- ROUTES PANNES ---
Flight::route('GET /panne',   [PanneController::class, 'index']);
Flight::route('POST /panne',  [PanneController::class, 'inserer']);
Flight::route('GET /journal', [PanneController::class, 'journal']);

// --- ROUTES SHANIA : rentables, salaire, pourcentages ---
Flight::route('GET /rentables',     [RapportController::class, 'rentables']);
Flight::route('GET /salaire',       [RapportController::class, 'salaire']);
Flight::route('POST /pourcentages', [RapportController::class, 'pourcentages']);

// --- ROUTES VERSEMENT FORMULAIRE ---
Flight::route('GET /versement-minimum', [CooperativeController::class, 'showVersementMinForm']);
Flight::route('POST /versement-minimum', [CooperativeController::class, 'saveVersementMinimum']);
Flight::route('GET /param-salaire', [CooperativeController::class, 'showParamSalaireForm']);
Flight::route('POST /param-salaire', [CooperativeController::class, 'saveParamSalaire']);
Flight::route('GET /salaires', [CooperativeController::class, 'salairesLivreurs']);


// Pannes : saisie (POST), motos disponibles et taux de pannes (GET)
Flight::route('GET /pannes', [PanneController::class, 'showPannes']);
Flight::route('POST /pannes', [PanneController::class, 'showPannes']);

