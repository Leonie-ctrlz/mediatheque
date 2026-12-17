<?php

use Mediatheque\Core\Flash;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= e($titre) ?> ・ Médiathèque</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <header>
        Médiathèque ・ <a href="/catalogue">
            Catalogue</a> ・ <a href="/documents/nouveau">
            Créer un document</a> ・ <a href="/emprunts/retards">
            Retards</a> ・ <a href="/membres">
            Adhérents</a> ・ <a href="/membres/nouveau">
            S'inscrire</a>
    </header>
    <main>
        <?php if ($flash = Flash::lire()): ?>
            <p class="flash <?= $flash['type'] ?>">
                <?= e($flash['message']) ?></p>
        <?php endif; ?>
        <?= $contenu ?>
    </main>
    <footer>Projet fil rouge DWWM</footer>
</body>

</html>