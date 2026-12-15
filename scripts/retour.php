<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository};
use Mediatheque\Service\Bibliotheque;

$pdo          = Database::connexion();
$documents    = new PdoDocumentRepository($pdo);
$membres      = new PdoMembreRepository($pdo);
$bibliotheque = new Bibliotheque($pdo);

// Awa emprunte Germinal (n° 6)
$emprunt = $bibliotheque->emprunter($membres->trouver(1), $documents->trouver(6), new DateTimeImmutable());
echo 'Après emprunt : ' . $documents->trouver(6) . PHP_EOL;

// Elle le rend
$bibliotheque->rendre($emprunt, new DateTimeImmutable());
echo 'Après retour  : ' . $documents->trouver(6) . PHP_EOL;

// Elle essaie de le rendre une 2e fois
try {
    $bibliotheque->rendre($emprunt, new DateTimeImmutable());
} catch (MediathequeException $e) {
    echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
}