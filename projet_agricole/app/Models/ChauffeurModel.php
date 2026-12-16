<?php
namespace App\Models;

use PDO;

class ChauffeurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM chauffeur ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
    }
}
