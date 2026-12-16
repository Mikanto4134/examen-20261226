<?php
use App\Controllers\InterventionController;
use App\Controllers\ListeParJourController;

Flight::route('GET /', [InterventionController::class, 'index']);
Flight::route('GET /liste', [ListeParJourController::class, 'liste']);

// À réactiver quand les contrôleurs seront créés
// Flight::route('GET /tracteurs-jour',    [App\Controllers\RapportController::class, 'tracteursParJour']);
// Flight::route('GET /benefice-tracteur', [App\Controllers\RapportController::class, 'beneficeParTracteur']);
// Flight::route('GET /salaires',          [App\Controllers\RapportController::class, 'salaires']);
// Flight::route('GET|POST /interventions/nouvelle', [InterventionController::class, 'create']);
