<?php
namespace App\Controllers;

use App\Models\ChauffeurModel;
use App\Models\InterventionModel;
use App\Models\ParcelleModel;
use App\Models\TracteurModel;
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

    public function create(): void
    {
        $db = Flight::get('db');
        $erreurs = [];

        if (Flight::request()->method === 'POST') {
            $d = Flight::request()->data->getData();
            $d['debut'] = str_replace('T', ' ', $d['debut']) . ':00';
            $d['fin']   = str_replace('T', ' ', $d['fin']) . ':00';

            if ($d['fin'] <= $d['debut'] || substr($d['fin'], 0, 10) !== substr($d['debut'], 0, 10)) {
                $erreurs[] = 'La fin doit être après le début, le même jour.';
            } elseif ($d['recette'] < 0 || $d['gasoil'] < 0) {
                $erreurs[] = 'Les montants doivent être positifs.';
            } else {
                try {
                    (new InterventionModel($db))->insert($d);
                    Flight::redirect('/');
                    return;
                } catch (\DomainException $e) {
                    $erreurs[] = $e->getMessage();
                }
            }
        }

        Flight::render('formulaire', [
            'tracteurs'  => (new TracteurModel($db))->findAll(),
            'chauffeurs' => (new ChauffeurModel($db))->findAll(),
            'parcelles'  => (new ParcelleModel($db))->findAll(),
            'erreurs'    => $erreurs,
        ]);
    }
}
