<?php
namespace app\controllers;

use app\models\PanneModel;
use Flight;

class PanneController
{
    private function model(): PanneModel
    {
        return new PanneModel(Flight::mysql());
    }

    public function index(string $erreur = ''): void
    {
        $date = ($_GET['date'] ?? '') ?: date('Y-m-d');
        $m = $this->model();
        Flight::render('panne', [
            'motos' => $m->motos(),
            'date' => $date,
            'disponibles' => $m->disponibles($date),
            'taux' => $m->taux(),
            'erreur' => $erreur,
        ]);
    }

    public function inserer(): void
    {
        $moto = (int) ($_POST['moto_id'] ?? 0);
        $debut = $_POST['date_debut'] ?? '';
        $fin = ($_POST['date_fin'] ?? '') ?: null;
        if ($moto === 0 || $debut === '' || ($fin !== null && $fin < $debut)) {
            $this->index('Moto et date de début obligatoires, fin après le début.');
            return;
        }
        $this->model()->insert($moto, $debut, $fin);
        Flight::redirect('/panne');
    }

    public function journal(): void
    {
        Flight::render('journal', ['lignes' => $this->model()->journal()]);
    }
}
