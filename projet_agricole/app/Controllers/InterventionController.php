<?php
namespace App\Controllers;

use App\Models\InterventionModel;
use Flight;

class InterventionController
{
    public function index(): void
    {
        // La connexion PDO est enregistrée dans public/index.php
        $model = new InterventionModel(Flight::get('db'));

        Flight::render('index', [
            'titre'    => 'Liste des interventions',
            'interventions' => $model->findAll(),
        ]);
    }
}
