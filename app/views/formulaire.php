<?php ob_start(); ?>
<form action="/etudiant/form" method="post">
    <p><label>Nom : <input type="text" name="nom"></label></p>
    <p><label>Prenoms : <input type="text" name="prenom"></label></p>
    <p><label>Email : <input type="text" name="email"></label></p>
    <p><label>Promo : <input type="text" name="promo"></label></p>
    <input type="submit" value="Inserer">
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
