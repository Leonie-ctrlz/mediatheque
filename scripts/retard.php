<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository, PdoEmpruntRepository};

$pdo = Database::connexion();
$emprunts = new PdoEmpruntRepository($pdo, new PdoDocumentRepository($pdo), new PdoMembreRepository($pdo));

$retards = $emprunts->enRetard(new DateTimeImmutable());

if ($retards === []) {
    echo 'Aucun emprunt en retard.' . PHP_EOL;
}

foreach ($retards as $e) {
    echo $e->getDocument()->getTitre() . ' — ' . $e->getMembre()->getNom()
        . ' — à rendre le ' . $e->getDateRetourPrevue()->format('d/m/Y') . PHP_EOL;
}