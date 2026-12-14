<?php

use app\controllers\CooperativeController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

if (empty($app) === true) {
    $app = Flight::app();
}

$router = $app->router();

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	// $router->get('/', function() use ($app) {
	// 	$app->render('accueil', [ 'message' => 'Bienvenue sur notre site' ]);
	// });

	Flight::route('GET /', [ CooperativeController::class, 'getLivreurs']);
	Flight::route('GET /form', [ CooperativeController::class, 'showForm']);
	
});