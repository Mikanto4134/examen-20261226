<?php
namespace App\Controllers;

use App\Models\ListeParJourModel;
use Flight;

class ListeParJourController
{
    public function liste(): void
    {
        $model = new ListeParJourModel(Flight::get('db'));

        Flight::render('listeParJour', [
            'listeparjour' => $model->listeparjour(),
        ]);
    }
}
