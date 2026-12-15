<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Salaires et pourcentages</title>
</head>
<body>
<p>
    <a href="/">Accueil</a> |
    <a href="/journal">Liste journalière</a> |
    <a href="/form">Nouvelle tournée</a> |
    <a href="/rentables">Tournées rentables</a> |
    <a href="/salaire">Salaires & pourcentages</a> |
    <a href="/panne">Pannes</a>
</p>
<hr>

<h1>Pourcentages du salaire</h1>
<?php if (!empty($erreur)) { ?><p><?= htmlspecialchars($erreur) ?></p><?php } ?>
<form method="post" action="/pourcentages">
  <p>Si versement ≥ minimum (%) : <input type="number" step="0.01" name="pct_haut" required></p>
  <p>Si versement < minimum (%) : <input type="number" step="0.01" name="pct_bas" required></p>
  <p>À partir du : <input type="date" name="date_application" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required></p>
  <button>Enregistrer</button>
</form>
<table border="1">
<tr><th>Depuis</th><th>≥ minimum</th><th>< minimum</th></tr>
<?php if (empty($parametres)) { ?>
    <tr><td colspan="3">Aucun paramètre enregistré.</td></tr>
<?php } else { ?>
    <?php foreach ($parametres as $p) { ?>
        <tr><td><?= htmlspecialchars($p['date_application']) ?></td><td><?= htmlspecialchars($p['pct_haut']) ?></td><td><?= htmlspecialchars($p['pct_bas']) ?></td></tr>
    <?php } ?>
<?php } ?>
</table>

<h1>Salaire journalier</h1>
<table border="1">
<tr><th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement</th><th>Minimum</th><th>%</th><th>Salaire</th></tr>
<?php if (empty($salaires)) { ?>
    <tr><td colspan="7">Aucun salaire calculé.</td></tr>
<?php } else { ?>
    <?php foreach ($salaires as $s) { ?>
        <tr><?php foreach ($s as $v) { ?><td><?= htmlspecialchars((string) $v) ?></td><?php } ?></tr>
    <?php } ?>
<?php } ?>
</table>
</body>
</html>
