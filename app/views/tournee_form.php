<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>

    <h3>Remplir le formulaire de tournée</h3>

    <form action="/tournees" method="post">

        <p>Livreur : <select name="livreur_id">
            <?php  foreach ($livreurs as $l) {?>
                <option value="<?= $l["id"] ?>"><?= $l["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Moto : <select name="moto_id">
            <?php  foreach ($motos as $m) {?>
                <option value="<?= $m["id"] ?>"><?= $m["modele"]?> <?= $m["immatriculation"]?></option>
            <?php }?>
        </select></p>

        <p>Dépôt : <select name="depot_id">
            <?php  foreach ($depots as $d) {?>
                <option value="<?= $d["id"] ?>"><?= $d["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Zone : <select name="zone_id">
            <?php  foreach ($zones as $z) {?>
                <option value="<?= $z["id"] ?>"><?= $z["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Date de début : <input type="datetime-local" name="dateDebut"></p>
        <p>Date de fin : <input type="datetime-local" name="dateFin"></p>
        <p>Recette : <input type="text" name="recette"></p>
        <p>Carburant : <input type="text" name="carburant"></p>
        <p><input type="submit" value="Inserer"></p>
    </form>


    <p>
        <?php if (!empty($message)) {
            echo $message; }?>
    </p>
    
</body>
</html>