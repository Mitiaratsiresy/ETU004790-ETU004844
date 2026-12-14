<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <header>
    </header>

    <main>
        <div class="container">
            <div class="hello">
                <h3>Liste des livreurs</h3>
                <table>
                    <tr>
                        <td>Id</td>
                        <td>Nom</td>
                        <td>Prenom</td>
                    </tr>

                    <?php foreach ($livreurs as $l) {?>
                        <tr>
                            <td><?= $l["id"]?></td>
                            <td><?= $l["nom"]?></td>
                            <td><?= $l["prenom"]?></td>
                        </tr>
                    <?php }?>

                </table>
            </div>
        </div>
    </main>

    <footer>
    </footer>
</body>
</html>