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

<h1>Versement minimum par moto</h1>

<?php if (!empty($message)): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form method="POST" action="/versement-minimum">
    <p>
        <label for="moto_id">Moto :</label>
        <select name="moto_id" id="moto_id" required>
            <option value="">-- Choisir une moto --</option>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= (int) $moto['id'] ?>">
                    <?= $moto['immatriculation'] . ' - ' . $moto['modele'] . ' (Min actuel : ' . $moto['versement_minimum'] . ')' ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="versement_minimum">Versement minimum journalier :</label>
        <input type="number" step="0.01" min="0" name="versement_minimum" id="versement_minimum" required>
    </p>

    <button type="submit">Enregistrer</button>
</form>
<?php $content = ob_get_clean(); echo $content; ?>
