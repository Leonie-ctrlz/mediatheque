<?php

declare(strict_types=1);

// Chargement automatique des classes
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Model\{Document, Livre, LivreNumerique, Dvd, Magazine, Membre, Emprunt};
use Mediatheque\Exception\{MediathequeException, DonneesInvalidesException, DocumentIndisponibleException};
use Mediatheque\Service\Bibliotheque;
use Mediatheque\Core\Database;
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository};

// Teste du nombre limite d'emprunts
$pdo          = Database::connexion();
$documents    = new PdoDocumentRepository($pdo);
$membres      = new PdoMembreRepository($pdo);
$bibliotheque = new Bibliotheque($pdo);

// Lina (n° 3) a déjà 1 emprunt en base : La Peste.
// On la recharge à chaque fois, comme sur le vrai site.
foreach ([13, 14, 15] as $numero) {
    try {
        $bibliotheque->emprunter($membres->trouver(3), $documents->trouver($numero), new DateTimeImmutable());
        echo "Lina emprunte le document $numero" . PHP_EOL;
    } catch (MediathequeException $e) {
        echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
    }
}