<?php

declare(strict_types=1);

// Chargement automatique des classes
spl_autoload_register(function (string $classe): void {
    require_once __DIR__ . '/src/Model/' . $classe . '.php';
});

// Test de la classe Livre
$dune = new Livre('Dune', 'Frank Herbert', '9782266320481');
echo $dune . PHP_EOL;

$dune->emprunter();
echo $dune . PHP_EOL;

try {
    $dune->emprunter();
} catch (LogicException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}