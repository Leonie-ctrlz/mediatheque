<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Model\Document;
use Mediatheque\Repository\PdoDocumentRepository;

$pdo = Database::connexion();
$documents = new PdoDocumentRepository($pdo);

// Tout se fait dans une transaction annulée à la fin :
// le script peut être relancé, la base de développement reste intacte.
$pdo->beginTransaction();

try {
    $piege = "'; DROP TABLE documents; --";

    // 1. On enregistre un livre avec le titre piège
    $livre = Document::depuisTableau([
        'type'   => 'livre',
        'titre'  => $piege,
        'createur' => 'Pirate Informatique',
        'isbn'   => '9782070360024',
    ]);
    $enregistre = $documents->enregistrer($livre);
    $id = $enregistre->getId();

    // 2. On le relit depuis la base
    $relu = $documents->trouver($id);
    echo 'Id      : ' . $id . PHP_EOL;
    echo 'Titre   : ' . $relu->getTitre() . PHP_EOL;
    echo 'Identique ? ' . ($relu->getTitre() === $piege ? 'OUI' : 'NON') . PHP_EOL;

    // 3. La table existe-t-elle toujours ?
    $total = (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();
    echo 'Documents en base : ' . $total . PHP_EOL;
} finally {
    $pdo->rollBack();
    echo 'Transaction annulée : la base est intacte.' . PHP_EOL;
}
