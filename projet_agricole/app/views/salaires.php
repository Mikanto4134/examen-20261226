<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Salaires</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<p><a href="./">← Interventions</a></p>

<h1>Salaire journalier des chauffeurs</h1>
<div class="tableau">
<table>
    <tr><th>Jour</th><th>Chauffeur</th><th>Tracteur</th><th>Recette</th><th>Minimum</th><th>Taux</th><th>Salaire (Ar)</th></tr>
    <?php foreach ($salaires as $s): ?>
    <tr>
        <td><?= date('d/m/Y', strtotime($s['jour'])) ?></td>
        <td><?= htmlspecialchars($s['chauffeur']) ?></td>
        <td><?= htmlspecialchars($s['immatriculation']) ?></td>
        <td><?= number_format($s['recette'], 0, ',', ' ') ?></td>
        <td><?= number_format($s['recette_minimum'], 0, ',', ' ') ?></td>
        <td><?= (float) $s['taux'] ?> %</td>
        <td><?= number_format($s['recette'] * $s['taux'] / 100, 0, ',', ' ') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>

<h2>Modifier les pourcentages</h2>
<?php foreach ($erreurs as $e): ?>
    <p class="erreur"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form action="salaires" method="POST">
    <p>Taux si la recette atteint le minimum (%) : </p>
    <input type="number" name="taux_haut" min="0" max="100" step="any" required><br>
    <p>Taux si la recette est inférieure (%) : </p>
    <input type="number" name="taux_bas" min="0" max="100" step="any" required><br>
    <p>Applicable à partir du : </p>
    <input type="date" name="date_debut" required><br>
    <button type="submit">Enregistrer</button>
</form>

<h2>Historique des taux</h2>
<ul>
    <?php foreach ($historique as $h): ?>
    <li>Depuis le <?= date('d/m/Y', strtotime($h['date_debut_validite'])) ?> :
        <?= (float) $h['taux_haut'] ?> % / <?= (float) $h['taux_bas'] ?> %</li>
    <?php endforeach; ?>
</ul>
</body>
</html>
