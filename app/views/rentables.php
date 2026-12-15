<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Tournées rentables</title>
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

<h1>Tournées les plus rentables par jour</h1>
<table border="1">
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Zone</th><th>Bénéfice</th></tr>
<?php if (empty($lignes)) { ?>
    <tr><td colspan="5">Aucune donnée disponible.</td></tr>
<?php } else { ?>
    <?php foreach ($lignes as $l) { ?>
        <tr><?php foreach ($l as $v) { ?><td><?= htmlspecialchars((string) $v) ?></td><?php } ?></tr>
    <?php } ?>
<?php } ?>
</table>
</body>
</html>
