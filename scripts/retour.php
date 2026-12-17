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
} finally {
    $pdo->rollBack();
    echo 'Transaction annulée : la base est intacte.' . PHP_EOL;
}
