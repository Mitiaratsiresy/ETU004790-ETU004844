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
        <div class="container">
            <div class="hello">
                <h1>Notre site de livraison</h1>
                <?php if(!empty($message)) { ?>
                <h3><?=$message?></h3>
                <?php } ?>
            </div>
        </div>
    </header>

    <main>
        <h1>Bienvenue sur notre site</h1>
    </main>
</body>
</html>