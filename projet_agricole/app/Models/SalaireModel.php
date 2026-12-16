<?php
namespace App\Models;

use DomainException;
use PDO;

class SalaireModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $sql = "SELECT a.date_affectation AS jour, c.nom || ' ' || COALESCE(c.prenom, '') AS chauffeur,
                       t.immatriculation, t.recette_minimum, SUM(i.recette) AS recette,
                       CASE WHEN SUM(i.recette) >= t.recette_minimum
                            THEN ps.taux_haut ELSE ps.taux_bas END AS taux
                FROM affectation a
                JOIN chauffeur c    ON c.id_chauffeur = a.id_chauffeur
                JOIN tracteur t     ON t.id_tracteur = a.id_tracteur
                JOIN intervention i ON i.id_affectation = a.id_affect
                JOIN parametre_salaire ps ON ps.date_debut_validite =
                     (SELECT MAX(date_debut_validite) FROM parametre_salaire
                      WHERE date_debut_validite <= a.date_affectation)
                GROUP BY a.id_affect
                ORDER BY jour, chauffeur";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function historique(): array
    {
        return $this->db->query('SELECT * FROM parametre_salaire ORDER BY date_debut_validite')
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Ajoute de nouveaux taux sans toucher aux anciens. */
    public function insert(float $haut, float $bas, string $date): void
    {
        $dernier = $this->db->query('SELECT MAX(date_affectation) FROM affectation')->fetchColumn();
        if ($dernier && $date <= $dernier) {
            throw new DomainException('La date doit être après le dernier jour travaillé ('
                . date('d/m/Y', strtotime($dernier)) . ').');
        }
        if (in_array($date, array_column($this->historique(), 'date_debut_validite'), true)) {
            throw new DomainException('Des taux existent déjà à cette date.');
        }
        $this->db->prepare('INSERT INTO parametre_salaire (taux_haut, taux_bas, date_debut_validite)
                            VALUES (?, ?, ?)')->execute([$haut, $bas, $date]);
    }
}
