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

<h1>Motos et livreurs par jour</h1>
<table border="1">
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Km</th><th>Recette</th><th>Carburant</th></tr>
<?php if (empty($lignes)) { ?>
    <tr><td colspan="6">Aucune donnée disponible.</td></tr>
<?php } else { ?>
    <?php foreach ($lignes as $l) { ?>
        <tr><?php foreach ($l as $v) { ?><td><?= htmlspecialchars((string) $v) ?></td><?php } ?></tr>
    <?php } ?>
<?php } ?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>
