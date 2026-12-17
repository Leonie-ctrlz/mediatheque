<?php

declare(strict_types=1);

// Chargement automatique des classes
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Model\{Document, Livre, LivreNumerique, Dvd, Magazine, Membre, Emprunt};
use Mediatheque\Exception\{MediathequeException, DonneesInvalidesException, DocumentIndisponibleException};
use Mediatheque\Service\Bibliotheque;
use Mediatheque\Repository\EmpruntsEnMemoire;
// Test de la classe Livre
$dune = new Livre('Dune', 'Frank Herbert', '9782266320481');
echo $dune . PHP_EOL;

$dune->emprunter();
echo $dune . PHP_EOL;

try {
    $dune->emprunter();
} catch (MediathequeException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

//un membre emprunte trois livres
$awa = new Membre('Awa', 'awa@email.fr');

$germinal = new Livre('Germinal', 'Emile Zola', '9782070360024');
$nana = new Livre('Nana', 'Emile Zola', '9782070360024');
$miserables = new Livre('Les Misérables', 'Victor Hugo', '9782070360024');

foreach ([$germinal, $nana, $miserables] as $livre) {
    $awa->ajouterEmprunt($livre);
    echo $awa->getNom() . ' a emprunté ' . $livre->getTitre() . PHP_EOL;
}

//4eme emprunt refusé
$belAmi = new Livre('Bel-Ami', 'Guy de Maupassant', '9782070360024');

try {
    $awa->ajouterEmprunt($belAmi);
} catch (MediathequeException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}
echo $belAmi . PHP_EOL;

//un membre avec email invalide
try {
    $malik = new Membre('Malik', 'pas-un-email');
} catch (DonneesInvalidesException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

//la boucle polymorphe
$documents = [
    new Livre('Dune', 'Frank Herbert', '9782266320481'),
    new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125),
    new Magazine('Revue Horizons', 12),
    new LivreNumerique('Initiation à PHP', 'A. Chariete', '1564766215746'),
];

foreach ($documents as $document) {
    echo $document->type() . ' ' . $document->dureePret() . ' jours ' . $document->__toString() . PHP_EOL;
}

$ebook = new LivreNumerique('Initiation à PHP', 'A. Chariete', 'AZERTYUIOPQSD');
$ebook->emprunter();
$ebook->emprunter(); //test double emprunt, aucune erreur
echo $ebook . PHP_EOL;

$geraldine = new Membre('Geraldine', 'Geygey@gmail.com');
$geraldine->ajouterEmprunt(new Dvd('Spiderman', 'Marvel', 130));
$geraldine->ajouterEmprunt(new Magazine('Spidercochon', 13));

echo $geraldine->getNom() . ' a ' . $geraldine->nombreEmprunts() . ' emprunts.' . PHP_EOL;

echo 'Geraldine inscrite le ' . $geraldine->getCreeLe()->format('d/m/Y H:i:s') . PHP_EOL;
echo 'Initiation à PHP crée le ' . $ebook->getCreeLe()->format('d/m/Y H:i:s') . PHP_EOL;

//test de la fabrique depuisTableau
$chihiro = Document::depuisTableau([
    'type' => 'dvd',
    'titre' => 'Le Voyage de Chihiro',
    'createur' => 'Hayao Miyazaki',
    'duree_minutes' => 125,
]);
echo get_class($chihiro) . ' : ' . $chihiro . PHP_EOL;
try {
    Document::depuisTableau(['type' => 'jeu']);
} catch (MediathequeException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

try {
    Document::depuisTableau([]);
} catch (MediathequeException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

//Récupération du préfix

echo $ebook . "préfix : " . $ebook::PREFIXE . PHP_EOL;
echo $ebook->getReference() . PHP_EOL;

//Test de Emprunt.php

//Date de retour prévue
$livreTest = new Livre('Les Aristochat', 'Tom McGowan et Tom Rowe', '5478135248643');
$emprunt = new Emprunt($livreTest, $geraldine, new DateTimeImmutable('03-03-2026'));
echo $emprunt->getDateRetourPrevue()->format('d/m/Y') . PHP_EOL;

//5 jours de retard
$le29 = new DateTimeImmutable('29-03-2026');
echo $emprunt->joursDeRetard($le29) . ' jours de retard' . PHP_EOL;

//1 en retard
function afficherRefus(MediathequeException $e): void
{
    echo (new ReflectionClass($e))->getShortName() . ': ' . $e->getMessage() . PHP_EOL;
}

$bibliotheque = new Bibliotheque(new EmpruntsEnMemoire());

$awa = new Membre('Awa', 'Awa@gmail.com');
$livreTest2 = new Livre("La Cité de L'Oubli", 'Sharon Cameron', '7648123457625');
$dvdTest = new Dvd("Rocky", 'John G. Avildsen', 48);
$magazineTest = new Magazine('Closer', 80);

$bibliotheque->emprunter($awa, $livreTest2, new DateTimeImmutable('03-03-2026'));
echo count($bibliotheque->empruntsEnRetard($le29)) . ' en retard.' . PHP_EOL;

//Déjà emprunté
try {
    $bibliotheque->emprunter($awa, $livreTest2, new DateTimeImmutable('04-03-2026'));
} catch (MediathequeException $e) {
    afficherRefus($e);
}

//Limite 3 emprunts
$bibliotheque->emprunter($awa, $dvdTest, new DateTimeImmutable('03-03-2026'));
$bibliotheque->emprunter($awa, $magazineTest, new DateTimeImmutable('03-03-2026'));
try {
    $bibliotheque->emprunter($awa, new Magazine('Automoto', 12), new DateTimeImmutable('05-03-2026'));
} catch (MediathequeException $e) {
    afficherRefus($e);
}

//Rendre
$thomas = new Membre('Thomas', 'Thomas@gmail.com');
$dune = new Livre('Dune', 'Frank Herbert', '9782266320481');

$empruntDune = $bibliotheque->emprunter($thomas, $dune, new DateTimeImmutable('06-03-2026'));
$bibliotheque->rendre($empruntDune, new DateTimeImmutable('10-03-2026'));
echo $dune . PHP_EOL;

//Rendre une 2ème fois

try {
    $bibliotheque->rendre($empruntDune, new DateTimeImmutable('10-03-2026'));
} catch (MediathequeException $e) {
    afficherRefus($e);
}
