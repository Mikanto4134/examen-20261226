<?php
namespace App\Models;

use PDO;

class ParcelleModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $sql = 'SELECT p.id_parcelle, p.nom, c.nom AS client
                FROM parcelle p JOIN client c ON c.id_client = p.id_client
                ORDER BY p.nom';
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
