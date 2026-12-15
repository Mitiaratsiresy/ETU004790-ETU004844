<?php
namespace app\models;
use PDO;

class PanneModel
{
    public function __construct(private PDO $db) {}

    public function motos(): array
    {
        return $this->db->query('SELECT * FROM motos ORDER BY immatriculation')->fetchAll();
    }

    public function insert(int $moto, string $debut, ?string $fin): void
    {
        $st = $this->db->prepare('INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES (?, ?, ?)');
        $st->execute([$moto, $debut, $fin]);
    }

    public function disponibles(string $date): array
    {
        $st = $this->db->prepare(
            'SELECT * FROM motos m WHERE NOT EXISTS (
                SELECT 1 FROM pannes p WHERE p.moto_id = m.id
                AND ? >= p.date_debut AND (p.date_fin IS NULL OR ? <= p.date_fin))');
        $st->execute([$date, $date]);
        return $st->fetchAll();
    }

    public function taux(): array
    {
        return $this->db->query(
            "WITH RECURSIVE jours AS (
                SELECT moto_id, date_debut AS jour, COALESCE(date_fin, CURDATE()) AS fin FROM pannes
                UNION ALL
                SELECT moto_id, jour + INTERVAL 1 DAY, fin FROM jours WHERE jour < fin
            )
            SELECT m.immatriculation AS moto, DATE_FORMAT(j.jour,'%Y-%m') AS mois,
                   COUNT(DISTINCT j.jour) AS jours_panne,
                   LEAST(ROUND(COUNT(DISTINCT j.jour) * 100 / 25, 2), 100) AS taux_pct
            FROM jours j JOIN motos m ON m.id = j.moto_id
            WHERE DAYOFWEEK(j.jour) <> 1
            GROUP BY m.id, m.immatriculation, DATE_FORMAT(j.jour,'%Y-%m')
            ORDER BY mois, moto")->fetchAll();
    }

    public function journal(): array
    {
        return $this->db->query(
            "SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto,
                    CONCAT(l.nom,' ',l.prenom) AS livreur, SUM(2 * d.km) AS km,
                    SUM(t.recette) AS recette, SUM(t.carburant) AS carburant
             FROM tournees t
             JOIN motos m ON m.id = t.moto_id
             JOIN livreurs l ON l.id = t.livreur_id
             JOIN distances d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
             GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom, l.prenom
             ORDER BY jour, moto")->fetchAll();
    }


    public function getMotosDisponibles(): array
    {
        $sql = "SELECT m.*
                FROM motos m
                WHERE m.id NOT IN (
                    SELECT DISTINCT p.moto_id
                    FROM pannes p
                    WHERE p.resolue = 0
                )
                ORDER BY m.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTauxPannes(): float
    {
        $stmtTotal = $this->db->prepare("SELECT COUNT(*) AS total FROM motos");
        $stmtTotal->execute();
        $rowTotal = $stmtTotal->fetch();
        $totalMotos = (int) $rowTotal['total'];

        if ($totalMotos === 0) {
            return 0.0;
        }

        $stmtPanne = $this->db->prepare("SELECT COUNT(DISTINCT moto_id) AS nb FROM pannes WHERE resolue = 0");
        $stmtPanne->execute();
        $rowPanne = $stmtPanne->fetch();
        $motosEnPanne = (int) $rowPanne['nb'];

        return round(($motosEnPanne * 100) / $totalMotos, 2);
    }

    public function showPannes(): void
    {
        $model = new PanneModel(Flight::db());
        $message = '';

        if (isset($_GET['date']) && trim((string) $_GET['date']) !== '') {
            $date = trim((string) $_GET['date']);
        } else {
            $date = date('Y-m-d');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['moto_id'])) {
                $motoId = (int) $_POST['moto_id'];
            } else {
                $motoId = 0;
            }

            if (isset($_POST['date_debut'])) {
                $dateDebut = trim((string) $_POST['date_debut']);
            } else {
                $dateDebut = '';
            }

            if (isset($_POST['date_fin']) && trim((string) $_POST['date_fin']) !== '') {
                $dateFin = trim((string) $_POST['date_fin']);
            } else {
                $dateFin = null;
            }

            if ($motoId > 0 && $dateDebut !== '') {
                $model->insert($motoId, $dateDebut, $dateFin);
                $message = 'Panne enregistree.';
            } else {
                $message = 'Veuillez choisir une moto et une date de debut.';
            }
        }

        Flight::render('pannes', [
            'message'           => $message,
            'date'              => $date,
            'motos'             => $model->motos(),
            'motos_disponibles' => $model->disponibles($date),
            'taux_pannes'       => $model->taux(),
        ]);
    }
}
