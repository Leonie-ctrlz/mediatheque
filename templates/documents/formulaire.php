<?php
$action ??= '/documents/nouveau';
$typeModifiable = $action === '/documents/nouveau';
?>
<h1><?= e($titre) ?></h1>

<?php if (isset($erreurs['general'])): ?>
    <p class="erreur"><?= e($erreurs['general']) ?></p>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>">
    <p>
        <label for="type">Type</label>
        <select name="type" id="type" <?= $typeModifiable ? '' : 'disabled' ?>>
            <option value="">-- Choisir --</option>
            <?php foreach([
                'livre'          =>'Livre',
                'livre_numerique'=>'Livre numérique',
                'dvd'            =>'DVD',
                'magazine'       =>'Magazine',
            ] as $valeur => $libelle) : ?>
                <option value="<?= $valeur ?>" <?=  ($valeurs['type'] ?? '') === $valeur ? 'selected' : '' ?>>
                    <?=  $libelle ?>
                </option>
            <?php endforeach ?>
        </select>
        <?php if (isset($erreurs['type'])): ?>
            <span class="erreur"><?= e($erreurs['type']) ?></span>
        <?php endif; ?>
    </p>

    <?php foreach ([
        'titre'         => 'Titre',
        'createur'      => 'Auteur ou réalisateur',
        'isbn'          => 'ISBN (livre)',
        'duree_minutes' => 'Durée en minutes (DVD)',
        'numero'        => 'Numéro (magazine)',
    ] as $champ => $libelle): ?>
        <p>
            <label for="<?= $champ ?>"><?= $libelle ?></label>
            <input type="text" name="<?= $champ ?>" id="<?= $champ ?>"
                   value="<?= e($valeurs[$champ] ?? '') ?>">
            <?php if (isset($erreurs[$champ])): ?>
                <span class="erreur"><?= e($erreurs[$champ]) ?></span>
            <?php endif; ?>
        </p>
    <?php endforeach; ?>

    <button type="submit">Enregistrer</button>
</form>