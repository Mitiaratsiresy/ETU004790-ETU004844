<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
    Flight::route('GET /etudiant/@id:[0-9]+/modifier', [EtudiantController::class, 'etudiantAmodifier']);
    Flight::route('POST /etudiant/@id:[0-9]+/modifier', [EtudiantController::class, 'modifier']);
    Flight::route('GET /etudiant/@id:[0-9]+/supprimer', [EtudiantController::class, 'supprimer']);

    Flight::route('GET /etudiant/form', function () {
        Flight::render('formulaire');
    });
    Flight::route('POST /etudiant/form', [EtudiantController::class, 'inserer']);
}, [new AuthMiddleware()]);

// Inserer
