<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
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

    <h3>Liste des livreurs</h3>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Prenom</th>
        </tr>
        <?php if (empty($livreurs)) { ?>
            <tr>
                <td colspan="3">Aucun livreur.</td>
            </tr>
        <?php } else { ?>
            <?php foreach ($livreurs as $l) { ?>
                <tr>
                    <td><?= (int) $l["id"] ?></td>
                    <td><?= htmlspecialchars($l["nom"]) ?></td>
                    <td><?= htmlspecialchars($l["prenom"]) ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>
</body>
</html>
