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
    // Le livre numérique « Initiation à PHP » (n° 5)
    try {
        $bibliotheque->emprunter($membres->trouver(1), $documents->trouver(5), new DateTimeImmutable());
        echo 'Awa a emprunté l\'e-book' . PHP_EOL;

        $bibliotheque->emprunter($membres->trouver(2), $documents->trouver(5), new DateTimeImmutable());
        echo 'Malik a emprunté l\'e-book' . PHP_EOL;

        $bibliotheque->emprunter($membres->trouver(3), $documents->trouver(5), new DateTimeImmutable());
        echo 'Lina a emprunté l\'e-book' . PHP_EOL;
    } catch (MediathequeException $e) {
        echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
    }

    echo 'En base : ' . $documents->trouver(5) . PHP_EOL;
} finally {
    $pdo->rollBack();
    echo 'Transaction annulée : la base est intacte.' . PHP_EOL;
}
