<h1><?= e($titre) ?></h1>

<?php if (isset($erreurs['general'])): ?>
    <p class="erreur"><?= e($erreurs['general']) ?></p>
<?php endif; ?>

<form method="POST" action="/membres/nouveau">
    <?php foreach (
        [
            'nom'         => 'Nom',
            'email'      => 'Email',
        ] as $champ => $libelle
    ): ?>
        <p>
            <label for="<?= $champ ?>"><?= $libelle ?></label>
            <input type="text" name="<?= $champ ?>" id="<?= $champ ?>"
                value="<?= e($valeurs[$champ] ?? '') ?>">
            <?php if (isset($erreurs[$champ])): ?>
                <span class="erreur"><?= e($erreurs[$champ]) ?></span>
            <?php endif; ?>
        </p>
    <?php endforeach; ?>

    <button type="submit">S'inscrire</button>
</form>