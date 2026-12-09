<?php

declare(strict_types=1);

// Chargement automatique des classes
spl_autoload_register(function (string $classe): void {
    $chemin = __DIR__ . '/src/' . str_replace('\\', '/', substr($classe, strlen('Mediatheque\\'))) . '.php';

    if (is_file($chemin)) {
        require_once $chemin;
    }
});
?>