<?php ob_start(); ?>
<p>
    <a href="/">Accueil</a> |
    <a href="/journal">Liste journalière</a> |
    <a href="/form">Nouvelle tournée</a> |
    <a href="/rentables">Tournées rentables</a> |
    <a href="/salaire">Salaires & pourcentages</a> |
    <a href="/panne">Pannes</a>
</p>
<hr>

<h1>Saisir une panne</h1>
<?php if (!empty($erreur)) { ?><p><?= htmlspecialchars($erreur) ?></p><?php } ?>
<form method="post" action="/panne">
  <p>Moto : <select name="moto_id">
    <?php foreach ($motos as $m) { ?><option value="<?= (int) $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option><?php } ?>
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
<?php if (empty($disponibles)) { ?>
  <li>Aucune moto disponible.</li>
<?php } else { ?>
  <?php foreach ($disponibles as $m) { ?><li><?= htmlspecialchars($m['immatriculation'] . ' - ' . $m['modele']) ?></li><?php } ?>
<?php } ?>
</ul>

<h1>Taux de panne par mois</h1>
<table border="1">
<tr><th>Moto</th><th>Mois</th><th>Jours</th><th>Taux %</th></tr>
<?php if (empty($taux)) { ?>
  <tr><td colspan="4">Aucune donnée disponible.</td></tr>
<?php } else { ?>
  <?php foreach ($taux as $t) { ?>
  <tr><td><?= htmlspecialchars($t['moto']) ?></td><td><?= htmlspecialchars($t['mois']) ?></td><td><?= htmlspecialchars($t['jours_panne']) ?></td><td><?= htmlspecialchars($t['taux_pct']) ?></td></tr>
  <?php } ?>
<?php } ?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>
