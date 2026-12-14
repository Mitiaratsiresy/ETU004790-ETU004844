<?php
namespace app\controllers;

use app\models\RapportModel;
use Flight;

class RapportController
{
    private function model(): RapportModel
    {
        return new RapportModel(Flight::mysql());
    }

    public function rentables(): void
    {
        Flight::render('rentables', ['lignes' => $this->model()->rentables()]);
    }

    public function salaire(string $erreur = ''): void
    {
        $m = $this->model();
        Flight::render('salaire', [
            'salaires' => $m->salaires(),
            'parametres' => $m->parametres(),
            'erreur' => $erreur,
        ]);
    }

    public function pourcentages(): void
    {
        $haut = $_POST['pct_haut'] ?? '';
        $bas = $_POST['pct_bas'] ?? '';
        $date = $_POST['date_application'] ?? '';
        // une date passee changerait les anciens salaires : interdit
        if (!is_numeric($haut) || !is_numeric($bas) || $haut < 0 || $haut > 100
            || $bas < 0 || $bas > 100 || $date < date('Y-m-d')) {
            $this->salaire('Pourcentages entre 0 et 100, et date à partir d\'aujourd\'hui.');
            return;
        }
        $this->model()->ajouterParametre((float) $haut, (float) $bas, $date);
        Flight::redirect('/salaire');
    }
}
