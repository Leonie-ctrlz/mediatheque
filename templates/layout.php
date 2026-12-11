<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titre) ?> ・ Médiathèque</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header> Médiathèque ・ <a href="/catalogue">Catalogue</a></header>
    <main>
        <?= $contenu ?>
    </main>
    <footer>Projet fil rouge DWWM</footer>
</body>
</html>