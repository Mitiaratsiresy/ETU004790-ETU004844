<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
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

    <h3>Remplir le formulaire de tournée</h3>

    <form action="/tournees" method="post">
        <p>Livreur : <select name="livreur_id">
            <?php foreach ($livreurs as $l) { ?>
                <option value="<?= (int) $l["id"] ?>"><?= htmlspecialchars($l["nom"]) ?></option>
            <?php } ?>
        </select></p>

        <p>Moto : <select name="moto_id">
            <?php foreach ($motos as $m) { ?>
                <option value="<?= (int) $m["id"] ?>"><?= htmlspecialchars($m["modele"] . ' ' . $m["immatriculation"]) ?></option>
            <?php } ?>
        </select></p>

        <p>Dépôt : <select name="depot_id">
            <?php foreach ($depots as $d) { ?>
                <option value="<?= (int) $d["id"] ?>"><?= htmlspecialchars($d["nom"]) ?></option>
            <?php } ?>
        </select></p>

        <p>Zone : <select name="zone_id">
            <?php foreach ($zones as $z) { ?>
                <option value="<?= (int) $z["id"] ?>"><?= htmlspecialchars($z["nom"]) ?></option>
            <?php } ?>
        </select></p>

        <p>Date de début : <input type="datetime-local" name="dateDebut"></p>
        <p>Date de fin : <input type="datetime-local" name="dateFin"></p>
        <p>Recette : <input type="text" name="recette"></p>
        <p>Carburant : <input type="text" name="carburant"></p>
        <p><input type="submit" value="Inserer"></p>
    </form>

    <?php if (!empty($message)) { ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php } ?>
</body>
</html>
