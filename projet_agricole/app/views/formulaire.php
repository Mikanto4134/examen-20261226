<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nouvelle intervention</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<p><a href="./">← Interventions</a></p>
<?php foreach ($erreurs as $e): ?>
    <p class="erreur"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form action="formulaire" method="POST">
    <h1>Insertion d'une nouvelle intervention</h1>

    <p>Tracteur : </p>
    <select name="id_tracteur" required>
        <option value="">-- choisir --</option>
        <?php foreach ($tracteurs as $t): ?>
            <option value="<?= $t['id_tracteur'] ?>"><?= htmlspecialchars($t['immatriculation']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <p>Chauffeur : </p>
    <select name="id_chauffeur" required>
        <option value="">-- choisir --</option>
        <?php foreach ($chauffeurs as $c): ?>
            <option value="<?= $c['id_chauffeur'] ?>"><?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <p>Parcelle : </p>
    <select name="id_parcelle" required>
        <option value="">-- choisir --</option>
        <?php foreach ($parcelles as $p): ?>
            <option value="<?= $p['id_parcelle'] ?>"><?= htmlspecialchars($p['nom'] . ' - ' . $p['client']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <p>Date et heure de début : </p>
    <input type="datetime-local" name="debut" required><br>

    <p>Date et heure de fin : </p>
    <input type="datetime-local" name="fin" required><br>

    <p>Recette (Ar) : </p>
    <input type="number" name="recette" min="0" required><br>

    <p>Gasoil (Ar) : </p>
    <input type="number" name="gasoil" min="0" required><br>

    <button type="submit">Enregistrer</button><br>
</form>
</body>
</html>
