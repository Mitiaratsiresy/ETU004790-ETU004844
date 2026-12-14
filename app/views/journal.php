<?php ob_start(); ?>
<p><a href="/">Pannes</a> | <a href="/journal">Liste journalière</a></p>
<h1>Motos et livreurs par jour</h1>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Km</th><th>Recette</th><th>Carburant</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><?php foreach ($l as $v): ?><td><?= htmlspecialchars((string) $v) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>