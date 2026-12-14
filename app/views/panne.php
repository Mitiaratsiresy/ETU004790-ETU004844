<?php ob_start(); ?>
<p><a href="/panne">Pannes</a> | <a href="/journal">Liste journalière</a></p>
<h1>Saisir une panne</h1>
<?php if ($erreur): ?><p style="color:#b00"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post" action="/panne">
  <p>Moto : <select name="moto_id">
    <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option><?php endforeach; ?>
  </select></p>
  <p>Début : <input type="date" name="date_debut" required></p>
  <p>Fin : <input type="date" name="date_fin"></p>
  <button>Enregistrer</button>
</form>

<h1>Motos disponibles</h1>
<form method="get" action="/panne">
  <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"> <button>Voir</button>
</form>
<ul>
<?php foreach ($disponibles as $m): ?><li><?= htmlspecialchars($m['immatriculation'] . ' - ' . $m['modele']) ?></li><?php endforeach; ?>
</ul>

<h1>Taux de panne par mois</h1>
<table>
<tr><th>Moto</th><th>Mois</th><th>Jours</th><th>Taux %</th></tr>
<?php foreach ($taux as $t): ?>
<tr><td><?= htmlspecialchars($t['moto']) ?></td><td><?= $t['mois'] ?></td><td><?= $t['jours_panne'] ?></td><td><?= $t['taux_pct'] ?></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>