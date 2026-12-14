<?php ob_start(); ?>
<form action="/etudiant/<?= $e['id'] ?>/modifier" method="post">
    <input type="hidden" name="id" value="<?= $e['id'] ?>">
    <p><label>Nom : <input type="text" name="nom" value="<?= $e['nom'] ?>"></label></p>
    <p><label>Prenoms : <input type="text" name="prenom" value="<?= $e['prenom'] ?>"></label></p>
    <p><label>Email : <input type="text" name="email" value="<?= $e['email'] ?>"></label></p>
    <p><label>Promo : <input type="text" name="promo" value="<?= $e['promo'] ?>"></label></p>
    <input type="submit" value="Modifier">
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
