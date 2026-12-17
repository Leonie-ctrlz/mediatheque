<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository, PdoEmpruntRepository};
use Mediatheque\Service\Bibliotheque;

$pdo          = Database::connexion();
$documents    = new PdoDocumentRepository($pdo);
$membres      = new PdoMembreRepository($pdo);
$bibliotheque = new Bibliotheque(new PdoEmpruntRepository($pdo, $documents, $membres));

// Tout se fait dans une transaction annulée à la fin :
// le script peut être relancé, la base de développement reste intacte.
$pdo->beginTransaction();

try {
    // Deux bibliothécaires ouvrent la fiche de Dune au même moment
    $duneVueParA = $documents->trouver(1);
    $duneVueParB = $documents->trouver(1);

    // A : Awa emprunte Dune
    $bibliotheque->emprunter($membres->trouver(1), $duneVueParA, new DateTimeImmutable());
    echo 'En base : ' . $documents->trouver(1) . PHP_EOL;

    // B : Malik veut emprunter le même exemplaire
    try {
        $bibliotheque->emprunter($membres->trouver(2), $duneVueParB, new DateTimeImmutable());
    } catch (MediathequeException $e) {
        echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
    }
} finally {
    $pdo->rollBack();
    echo 'Transaction annulée : la base est intacte.' . PHP_EOL;
}
