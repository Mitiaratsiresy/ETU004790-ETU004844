<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class EtudiantModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function insert(string $nom, string $prenom, string $email, string $promo): void
    {
        $stmt = "insert into etudiant(nom, prenom, email, promo) values ('%s', '%s', '%s', '%s')";
        $stmt = sprintf($stmt, $nom, $prenom, $email, $promo);
        $this->db->query($stmt);
    }

    public function update(int $id, string $nom, string $prenom, string $email, string $promo): void
    {
        $stmt = "update etudiant set nom='%s', prenom='%s', email='%s', promo='%s' where id=%d";
        $stmt = sprintf($stmt, $nom, $prenom, $email, $promo, $id);
        $this->db->query($stmt);
    }

    public function delete(int $id): void
    {
        $stmt = "delete from etudiant where id=%d";
        $stmt = sprintf($stmt, $id);
        $this->db->query($stmt);
    }
}
