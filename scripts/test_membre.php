<?php

declare(strict_types=1);

// Chargement automatique des classes
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Exception\{MediathequeException, DonneesInvalidesException};
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository};
use Mediatheque\Service\Bibliotheque;
use Mediatheque\Model\Membre;

$membres = new PdoMembreRepository(Database::connexion());

// Même courriel qu'Awa : doit être refusé (RG-19)
$awa = $membres->trouver(1);
//Test affichage membre déjà existant
echo 'Awa enregistré :' . PHP_EOL . 'Id : ' . $awa->getId() . PHP_EOL .'Numéro de Carte : '. $awa->getNumeroCarte() . PHP_EOL . 'Nom : ' . $awa->getNom() . PHP_EOL . 'Email : ' . $awa->getEmail() . PHP_EOL;
try {
    $membres->enregistrer(new Membre('Copie', $awa->getEmail()));
    echo 'PROBLÈME : le doublon a été accepté !' . PHP_EOL;
} catch (DonneesInvalidesException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}