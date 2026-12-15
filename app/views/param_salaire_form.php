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

<h1>Pourcentages de salaire</h1>

<?php if (!empty($message)): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<p>
    Taux actifs actuels :
    <strong><?= $params['taux_normal'] ?> %</strong> (si versement ≥ minimum) /
    <strong><?= $params['taux_reduit'] ?> %</strong> (si versement < minimum).
</p>

<form method="POST" action="/param-salaire">
    <p>
        <label for="taux_normal">Pourcentage si versement ≥ minimum (%) :</label>
        <input type="number" min="0" name="taux_normal" id="taux_normal"
               value="<?= $params['taux_normal'] ?>" required>
    </p>

    <p>
        <label for="taux_reduit">Pourcentage si versement < minimum (%) :</label>
        <input type="number" min="0" name="taux_reduit" id="taux_reduit"
               value="<?= $params['taux_reduit'] ?>" required>
    </p>

    <p>
        <label for="date_application">Date d'application :</label>
        <input type="date" name="date_application" id="date_application"
               value="<?= date('Y-m-d') ?>" required>
    </p>

    <button type="submit">Enregistrer les pourcentages</button>
</form>
<?php $content = ob_get_clean(); echo $content; ?>
