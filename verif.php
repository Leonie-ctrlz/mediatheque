<?php

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use Mediatheque\Model\{Document, Dvd, Livre, Statut};

function verifier(string $nom, bool $condition): void
{
    echo ($condition ? '[OK] ' : '[ÉCHEC] ') . $nom . PHP_EOL;
}

function verifierException(string $nom, callable $action, string $exception): void
{
    try {
        $action();
        verifier($nom, false);
    } catch (\Throwable $e) {
        verifier($nom, $e instanceof $exception);
    }
}

//Cas 1
$dvd = Document::depuisTableau(['type' => 'dvd', 'titre' => 'Chihiro', 'realisateur' => 'Miyazaki', 'duree_minutes' => 125,]);

verifier('depuisTableau construit un Dvd', $dvd instanceof Dvd);

//Cas 2
verifierException('depuisTableau refuse le type « jeu »', fn () => Document::depuisTableau(['type' => 'jeu']), InvalidArgumentException::class);

//Cas 3
$livre = Document::depuisTableau(['type' => 'livre', 'titre' => 'Voyage au centre la terre', 'auteur' => 'Jules Vernes', 'isbn' => '5468217264538',]);

verifier('Un document neuf est Disponible ', $livre->getStatut() === Statut::Disponible);

//Cas 4
$livre->emprunter();

verifier('Le document est emprunté ', $livre->getStatut() === Statut::Emprunte);

//Cas 5
verifier('Un DVD se prête 7 jours ', $dvd->dureePret() === 7);

//Cas 6
$livre2 = Document::depuisTableau(['type' => 'livre', 'titre' => "L'apprenti de l'Épouvanteur", 'auteur' => 'Joseph Delaney', 'isbn' => '4685127547512',]);
$livre3 = Document::depuisTableau(['type' => 'livre', 'titre' => "L'Odyssé", 'auteur' => 'Richard', 'isbn' => '5423214342441',]);

$numero1 = (int) substr($livre->getReference(), 4);
$numero2 = (int) substr($livre2->getReference(), 4);
$numero3 = (int) substr($livre3->getReference(), 4);

verifier('La référence du livre suivant est incrémenté de 1 ', $numero2 === $numero1 + 1);

?>