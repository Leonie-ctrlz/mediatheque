<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';   // même ligne que dans tes autres scripts

use Mediatheque\Core\Database;
use Mediatheque\Model\Membre;
use Mediatheque\Repository\{PdoDocumentRepository, PdoEmpruntRepository, PdoMembreRepository};
use Mediatheque\Service\Bibliotheque;

$pdo = Database::connexion();
$documents = new PdoDocumentRepository($pdo);
$biblio = new Bibliotheque(
    new PdoEmpruntRepository($pdo, $documents, new PdoMembreRepository($pdo))
);

// Petite fonction pour lire le statut directement en base
function statut(PDO $pdo, int $id): string
{
    $st = $pdo->prepare('SELECT statut FROM documents WHERE id = :id');
    $st->execute([':id' => $id]);
    return (string) $st->fetchColumn();
}

$document = $documents->trouver(6);   // Germinal, disponible
$fantome = Membre::depuisTableau([
    'id'           => 999,
    'numero_carte' => 'MQV-0000-99999',
    'nom'          => 'Fantôme',
    'email'        => 'fantome@exemple.fr',
]);

echo 'Avant  : ' . statut($pdo, 6) . PHP_EOL;

try {
    $biblio->emprunter($fantome, $document, new DateTimeImmutable('03-03-2026'));
    echo 'PROBLÈME : l\'emprunt a réussi !' . PHP_EOL;
} catch (Throwable $e) {
    echo 'Panne  : ' . get_class($e) . ' — ' . $e->getMessage() . PHP_EOL;
}

echo 'Après  : ' . statut($pdo, 6) . PHP_EOL;
