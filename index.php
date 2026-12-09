<?php

declare(strict_types=1);

// Chargement automatique des classes
spl_autoload_register(function (string $classe): void {
    $chemin = __DIR__ . '/src/' . str_replace('\\', '/', substr($classe, strlen('Mediatheque\\'))) . '.php';

    if (is_file($chemin)) {
        require_once $chemin;
    }
});

use Mediatheque\Model\{Document, Livre, LivreNumerique, Dvd, Magazine, Membre};

// Test de la classe Livre
$dune = new Livre('Dune', 'Frank Herbert', '9782266320481');
echo $dune . PHP_EOL;

$dune->emprunter();
echo $dune . PHP_EOL;

try {
    $dune->emprunter();
} catch (LogicException $e) {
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
} catch (LogicException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}
echo $belAmi . PHP_EOL;

//un membre avec email invalide
try {
    $malik = new Membre('Malik', 'pas-un-email');
} catch (InvalidArgumentException $e) {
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
    'realisateur' => 'Hayao Miyazaki',
    'duree_minutes' => 125,
]);
echo get_class($chihiro) . ' : ' . $chihiro . PHP_EOL;
try {
    Document::depuisTableau(['type' => 'jeu']);
} catch (InvalidArgumentException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

try {
    Document::depuisTableau([]);
} catch (InvalidArgumentException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}
 
//Récupération du préfix

echo $ebook . "préfix : " . $ebook::PREFIXE . PHP_EOL;
echo $ebook->getReference() . PHP_EOL;