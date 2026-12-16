<?php ob_start(); ?>
<h1>Liste des interventions par jours</h1>

<?php if (empty($listeparjour)): ?>
<p>Aucune intervention enregistrée.</p>
<?php else: ?>
<table>
  <tr>

    <th>Jour</th>
    <th>Tracteur</th>
    <th>Chauffeur</th>
    <th>Surface (ha)</th>
    <th>Recette (Ar)</th>
    <th>Gasoil (Ar)</th>
    <th>Bénéfice (Ar)</th>
  </tr>
  <?php foreach ($listeparjour as $i): ?>
  <tr>
    <td><?= date('d/m/Y', strtotime($i['jour'])) ?></td>
    <td><?= htmlspecialchars($i['immatriculation']) ?></td>
    <td><?= htmlspecialchars($i['chauffeur']) ?></td>
    <td><?= number_format($i['hectares'], 2, ',', ' ') ?></td>
    <td><?= number_format($i['recette'], 0, ',', ' ') ?></td>
    <td><?= number_format($i['gasoil'], 0, ',', ' ') ?></td>
    <td><?= number_format($i['recette'] - $i['gasoil'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

