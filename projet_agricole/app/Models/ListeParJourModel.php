<?php
namespace App\Models;

use PDO;

/** Accès à la table intervention : tout le SQL des interventions est ici. */
class ListeParJourModel
{
    public function __construct(private PDO $db)
    {
    }

    public function listeparjour(): array
    {
        $sql = "SELECT 
                a.date_affectation AS jour, 
                t.immatriculation, 
                c.nom || ' ' || c.prenom AS chauffeur,
                SUM(p.surface_ha) AS hectares, 
                SUM(i.recette) AS recette, 
                SUM(i.gasoil) AS gasoil
            FROM affectation a
            JOIN tracteur t     ON t.id_tracteur = a.id_tracteur
            JOIN chauffeur c    ON c.id_chauffeur = a.id_chauffeur
            JOIN intervention i ON i.id_affectation = a.id_affect
            JOIN parcelle p     ON p.id_parcelle = i.id_parcelle
            GROUP BY a.id_affect
            ORDER BY jour, t.immatriculation";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
