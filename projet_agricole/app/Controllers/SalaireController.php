<?php
namespace App\Controllers;

use App\Models\SalaireModel;
use Flight;

class SalaireController
{
    public function index(): void
    {
        $model = new SalaireModel(Flight::get('db'));
        $erreurs = [];

        if (Flight::request()->method === 'POST') {
            $d = Flight::request()->data->getData();
            $haut = $d['taux_haut'] ?? '';
            $bas  = $d['taux_bas'] ?? '';
            $date = \DateTime::createFromFormat('Y-m-d', $d['date_debut'] ?? '');

            if (!is_numeric($haut) || !is_numeric($bas) || min($haut, $bas) < 0 || max($haut, $bas) > 100) {
                $erreurs[] = 'Les pourcentages doivent être entre 0 et 100.';
            } elseif (!$date) {
                $erreurs[] = 'Date invalide.';
            } else {
                try {
                    $model->insert((float) $haut, (float) $bas, $date->format('Y-m-d'));
                    Flight::redirect('/salaires');
                    return;
                } catch (\DomainException $e) {
                    $erreurs[] = $e->getMessage();
                }
            }
        }

        Flight::render('salaires', [
            'salaires'   => $model->findAll(),
            'historique' => $model->historique(),
            'erreurs'    => $erreurs,
        ]);
    }
}
