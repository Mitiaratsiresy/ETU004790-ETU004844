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

<h1>Bénéfice par moto</h1>

<table border="1">
    <tr>
        <th>Moto</th>
        <th>Total recettes</th>
        <th>Total carburant</th>
        <th>Bénéfice net</th>
    </tr>
    <?php if (empty($lignes)): ?>
        <tr>
            <td colspan="4">Aucune donnée disponible.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($lignes as $row): ?>
            <tr>
                <td><?= $row['immatriculation'] . ' - ' . $row['modele'] ?></td>
                <td><?= $row['total_recettes'] ?></td>
                <td><?= $row['total_carburant'] ?></td>
                <td><?= $row['benefice_net'] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>
