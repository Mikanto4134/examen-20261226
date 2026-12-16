<?php
// Usage : php init_db.php
// Crée database/cooperative.sqlite à partir de schema.sql puis seed.sql

$dossier = __DIR__ . '/database';
$fichier = $dossier . '/cooperative.sqlite';

if (file_exists($fichier)) {
    unlink($fichier);   // on repart d'une base vide
}

try {
    $pdo = new PDO('sqlite:' . $fichier);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec(file_get_contents($dossier . '/schema.sql'));
    $pdo->exec(file_get_contents($dossier . '/seed.sql'));

    echo "Base créée : $fichier\n";
    foreach (['tracteur', 'chauffeur', 'client', 'parcelle', 'affectation',
              'intervention', 'panne', 'parametre_salaire'] as $table) {
        $n = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo str_pad($table, 20) . $n . " ligne(s)\n";
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    exit(1);
}