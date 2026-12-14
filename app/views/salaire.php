<!DOCTYPE html>
<meta charset="utf-8">
<style>td,th{border:1px solid #ccc;padding:4px 8px}table{border-collapse:collapse}</style>
<p><a href="/panne">Pannes</a> | <a href="/journal">Liste journalière</a> | <a href="/rentables">Rentables</a> | <a href="/salaire">Salaire</a></p>
<h1>Pourcentages du salaire</h1>
<?php if ($erreur): ?><p style="color:#b00"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post" action="/pourcentages">
  <p>Si versement ≥ minimum (%) : <input type="number" step="0.01" name="pct_haut" required></p>
  <p>Si versement &lt; minimum (%) : <input type="number" step="0.01" name="pct_bas" required></p>
  <p>À partir du : <input type="date" name="date_application" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required></p>
  <button>Enregistrer</button>
</form>
<table>
<tr><th>Depuis</th><th>≥ minimum</th><th>&lt; minimum</th></tr>
<?php foreach ($parametres as $p): ?>
<tr><td><?= $p['date_application'] ?></td><td><?= $p['pct_haut'] ?></td><td><?= $p['pct_bas'] ?></td></tr>
<?php endforeach; ?>
</table>

<h1>Salaire journalier</h1>
<table>
<tr><th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement</th><th>Minimum</th><th>%</th><th>Salaire</th></tr>
<?php foreach ($salaires as $s): ?>
<tr><?php foreach ($s as $v): ?><td><?= htmlspecialchars((string) $v) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</table>
