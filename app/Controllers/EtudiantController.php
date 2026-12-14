<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }

    public function etudiantAmodifier(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('modifier', ['e' => $etudiant]);
    }

    public function inserer(): void
    {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $promo = $_POST['promo'] ?? '';
        if ($nom === '' || $prenom === '' || $email === '' || $promo === '') {
            Flight::render('formulaire', ['erreur' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $model = new EtudiantModel(Flight::db());
        $model->insert($nom, $prenom, $email, $promo);
        Flight::redirect('/');
    }

    public function modifier(String $id): void
    {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $promo = $_POST['promo'] ?? '';
        if ($nom === '' || $prenom === '' || $email === '' || $promo === '') {
            Flight::render('modifier', ['erreur' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $model = new EtudiantModel(Flight::db());
        $model->update((int) $id, $nom, $prenom, $email, $promo);
        Flight::redirect('/');
    }

    public function supprimer(String $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $model->delete((int) $id);
        Flight::redirect('/');
    }
}
