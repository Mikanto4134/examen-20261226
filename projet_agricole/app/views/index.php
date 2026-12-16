<?php ob_start(); ?>
<h1>Liste des interventions</h1>
<p><a href="formulaire">+ Nouvelle intervention</a> | <a href="salaires">Salaires</a></p>
<p><a href="liste">liste des interventions</a></p>
<h2>test et debugage</h2>

<?php if (empty($interventions)): ?>
<p>Aucune intervention enregistrée.</p>
<?php else: ?>
<table>
  <tr>
    <th>#</th>
    <th>Début</th>
    <th>Fin</th>
    <th>Chauffeur</th>
    <th>Tracteur</th>
    <th>Client</th>
    <th>Parcelle</th>
    <th>Surface (ha)</th>
    <th>Recette (Ar)</th>
    <th>Gasoil (Ar)</th>
    <th>Bénéfice (Ar)</th>
  </tr>
  <?php foreach ($interventions as $i): ?>
  <tr>
    <td><?= (int) $i['id_intervention'] ?></td>
    <td><?= date('d/m/Y H:i', strtotime($i['date_heure_debut'])) ?></td>
    <td><?= date('d/m/Y H:i', strtotime($i['date_heure_fin'])) ?></td>
    <td><?= htmlspecialchars($i['chauffeur']) ?></td>
    <td><?= htmlspecialchars($i['immatriculation']) ?></td>
    <td><?= htmlspecialchars($i['client']) ?></td>
    <td><?= htmlspecialchars($i['parcelle']) ?></td>
    <td><?= number_format($i['surface_ha'], 2, ',', ' ') ?></td>
    <td><?= number_format($i['recette'], 0, ',', ' ') ?></td>
    <td><?= number_format($i['gasoil'], 0, ',', ' ') ?></td>
    <td><?= number_format($i['benefice'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

