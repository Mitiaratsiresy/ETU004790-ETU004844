<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>

    <h3>Remplir le formulaire de tournée</h3>

    <form action="" method="post">

        <p>Livreur : <select name="livreur">
            <?php  foreach ($livreurs as $l) {?>
                <option value="<?= $l["id"] ?>"><?= $l["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Moto : <select name="moto">
            <?php  foreach ($motos as $m) {?>
                <option value="<?= $m["id"] ?>"><?= $m["modele"]?> <?= $m["immatriculation"]?></option>
            <?php }?>
        </select></p>

        <p>Dépôt : <select name="depot">
            <?php  foreach ($depots as $d) {?>
                <option value="<?= $d["id"] ?>"><?= $d["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Zone : <select name="zone">
            <?php  foreach ($zones as $z) {?>
                <option value="<?= $z["id"] ?>"><?= $z["nom"]?></option>
            <?php }?>
        </select></p>

        <p>Date de début : <input type="date" name="dateDebut"></p>
        <p>Date de fin : <input type="date" name="dateFin"></p>
        <p>Recette : <input type="text" name="recette"></p>
        <p>Carburant : <input type="text" name="carburant"></p>
    </form>
    
</body>
</html>