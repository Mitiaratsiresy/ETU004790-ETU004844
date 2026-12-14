<!DOCTYPE html>
<meta charset="utf-8">
<style>td,th{border:1px solid #ccc;padding:4px 8px}table{border-collapse:collapse}</style>
<p><a href="/panne">Pannes</a> | <a href="/journal">Liste journalière</a> | <a href="/rentables">Rentables</a> | <a href="/salaire">Salaire</a></p>
<h1>Tournées les plus rentables par jour</h1>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Zone</th><th>Bénéfice</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><?php foreach ($l as $v): ?><td><?= htmlspecialchars((string) $v) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</table>
