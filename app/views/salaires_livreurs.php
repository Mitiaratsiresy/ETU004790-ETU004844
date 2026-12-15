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

<h1>Salaires journaliers des livreurs</h1>

<form method="GET" action="/salaires">
    <p>
        <label for="date_jour">Date de la journée :</label>
        <input type="date" name="date_jour" id="date_jour"
               value="<?= $date_jour ?>">
        <button type="submit">Afficher</button>
        <button type="submit" name="calculer" value="1">Calculer et enregistrer</button>
    </p>
</form>

<table border="1">
    <tr>
        <th>Livreur</th>
        <th>Moto</th>
        <th>Versement du jour</th>
        <th>Versement minimum</th>
        <th>Taux appliqué (%)</th>
        <th>Salaire journalier</th>
    </tr>
    <?php if (empty($salaires)){?>
        <tr>
            <td colspan="6">Aucun salaire enregistré pour cette date.</td>
        </tr>
    <?php }else{ ?>
        <?php foreach ($salaires as $ligne){?>
            <tr>
                <td><?= $ligne['livreur_nom'] ?></td>
                <td><?= $ligne['immatriculation'] . ' - ' . $ligne['modele'] ?></td>
                <td><?= $ligne['versement_jour'] ?></td>
                <td><?= $ligne['versement_minimum'] ?></td>
                <td><?= $ligne['taux_applique'] ?> %</td>
                <td><strong><?= $ligne['salaire'] ?></strong></td>
            </tr>
        <?php } ?>
    <?php }?>
</table>
<?php $content = ob_get_clean(); echo $content; ?>
