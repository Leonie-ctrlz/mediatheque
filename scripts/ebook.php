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

// Le livre numérique « Initiation à PHP » (n° 5)
try {
    $bibliotheque->emprunter($membres->trouver(1), $documents->trouver(5), new DateTimeImmutable());
    echo 'Awa a emprunté l\'e-book' . PHP_EOL;

    $bibliotheque->emprunter($membres->trouver(2), $documents->trouver(5), new DateTimeImmutable());
    echo 'Malik a emprunté l\'e-book' . PHP_EOL;

    $bibliotheque->emprunter($membres->trouver(2), $documents->trouver(5), new DateTimeImmutable());
    echo 'Coco a emprunté l\'e-book' . PHP_EOL;
} catch (MediathequeException $e) {
    echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
}

echo 'En base : ' . $documents->trouver(5) . PHP_EOL;
