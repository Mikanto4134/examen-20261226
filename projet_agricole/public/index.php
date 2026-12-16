<?php
require __DIR__ . '/../vendor/autoload.php';

// Connexion à la base SQLite
Flight::set('db', require __DIR__ . '/../app/config/database.php');
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Toutes les routes sont dans app/config/routes.php
require __DIR__ . '/../app/config/routes.php';

Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
Flight::start();
