<?php
namespace App\Models;

use DomainException;
use PDO;

/** Accès à la table intervention : tout le SQL des interventions est ici. */
class InterventionModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $sql = "SELECT i.id_intervention,
                       i.date_heure_debut,
                       i.date_heure_fin,
                       c.nom || ' ' || COALESCE(c.prenom, '') AS chauffeur,
                       t.immatriculation,
                       cl.nom AS client,
                       p.nom  AS parcelle,
                       p.surface_ha,
                       i.recette,
                       i.gasoil,
                       i.recette - i.gasoil AS benefice
                FROM intervention i
                JOIN affectation a ON a.id_affect    = i.id_affectation
                JOIN chauffeur c   ON c.id_chauffeur = a.id_chauffeur
                JOIN tracteur t    ON t.id_tracteur  = a.id_tracteur
                JOIN parcelle p    ON p.id_parcelle  = i.id_parcelle
                JOIN client cl     ON cl.id_client   = p.id_client
                ORDER BY i.date_heure_debut";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    /** Enregistre une intervention ; lève une DomainException si une règle est violée. */
    public function insert(array $d): void
    {
        $jour = substr($d['debut'], 0, 10);

        $this->db->beginTransaction();
        try {
            if ($this->one('SELECT 1 FROM panne WHERE id_tracteur = ? AND ? BETWEEN date_debut AND date_fin',
                           [$d['id_tracteur'], $jour])) {
                throw new DomainException('Ce tracteur est en panne à cette date.');
            }

            $id = $this->affectation((int) $d['id_chauffeur'], (int) $d['id_tracteur'], $jour);

            if ($this->one('SELECT 1 FROM intervention WHERE id_affectation = ?
                            AND date_heure_debut < ? AND date_heure_fin > ?',
                           [$id, $d['fin'], $d['debut']])) {
                throw new DomainException('Cet horaire chevauche une autre intervention.');
            }

            $this->db->prepare('INSERT INTO intervention
                (id_affectation, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil)
                VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([$id, $d['id_parcelle'], $d['debut'], $d['fin'], $d['recette'], $d['gasoil']]);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Retrouve ou crée l'affectation chauffeur / tracteur du jour. */
    private function affectation(int $chauffeur, int $tracteur, string $jour): int
    {
        $a = $this->one('SELECT * FROM affectation WHERE date_affectation = ?
                         AND (id_chauffeur = ? OR id_tracteur = ?)', [$jour, $chauffeur, $tracteur]);

        if (!$a) {
            $this->db->prepare('INSERT INTO affectation (id_chauffeur, id_tracteur, date_affectation)
                                VALUES (?, ?, ?)')->execute([$chauffeur, $tracteur, $jour]);
            return (int) $this->db->lastInsertId();
        }
        if ((int) $a['id_chauffeur'] !== $chauffeur || (int) $a['id_tracteur'] !== $tracteur) {
            throw new DomainException('Ce chauffeur ou ce tracteur est déjà affecté autrement ce jour-là.');
        }
        return (int) $a['id_affect'];
    }

    private function one(string $sql, array $params): array|false
    {
        $q = $this->db->prepare($sql);
        $q->execute($params);
        return $q->fetch(PDO::FETCH_ASSOC);
    }
}
