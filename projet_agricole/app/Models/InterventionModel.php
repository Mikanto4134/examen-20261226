<?php
namespace App\Models;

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

}
