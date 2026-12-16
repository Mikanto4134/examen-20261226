<?php
namespace App\Models;

use PDO;

class TracteurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM tracteur ORDER BY immatriculation')->fetchAll(PDO::FETCH_ASSOC);
    }
}
