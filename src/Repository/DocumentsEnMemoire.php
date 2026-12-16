<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Document;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\Livre;
use Mediatheque\Model\LivreNumerique;
use Mediatheque\Model\Magazine;

class DocumentsEnMemoire implements DocumentRepository
{
    /** @var array<int, Document> */
    private array $documents;

    public function __construct()
    {
        $this->documents = [
            1 => new Livre('Dune', 'Frank Herbert', '9782266320481'),
            2 => new Livre('Les Misérables', 'Victor Hugo', '9782253096344'),
            3 => new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125),
            4 => new Magazine('Revue Horizons', 12),
            5 => new LivreNumerique('Initiation à PHP', 'A. Chariete', '9780000000001'),
            6 => new Livre('Germinal', 'Émile Zola', '9782070409181'),
            7 => new Livre('Nana', 'Émile Zola', '9782070360024'),
            8 => new Livre('Bel-Ami', 'Guy de Maupassant', '9782253004226'),
            9 => new Livre('La Peste', 'Albert Camus', '9782070360420'),
            10 => new Dvd('Mon voisin Totoro', 'Hayao Miyazaki', 86),
            11 => new Magazine('Programmez !', 266),
            12 => new Livre('Le <b>gras</b> expliqué aux débutants', 'A. Testeur', '9780000000002'),
            13 => new Livre('Le Tour du monde en quatre-vingts jours', 'Jules Verne', '9782253010692'),
            14 => new Livre('1984', 'George Orwell', '9782070368228'),
            15 => new Livre('Le Petit Prince', 'Antoine de Saint-Exupéry', '9782070612758'),
            16 => new Dvd('Princesse Mononoké', 'Hayao Miyazaki', 134),
            17 => new Dvd('Interstellar', 'Christopher Nolan', 169),
            18 => new Dvd('Inception', 'Christopher Nolan', 148),
            19 => new Magazine('Science & Vie', 1280),
            20 => new Magazine('Linux Magazine', 281),
            21 => new Livre('L\'Étranger', 'Albert Camus', '9782070360024'),
            22 => new Livre('Madame Bovary', 'Gustave Flaubert', '9782070413119'),
            23 => new LivreNumerique('Clean Code', 'Robert C. Martin', '9780132350884'),
            24 => new Dvd('Parasite', 'Bong Joon-ho', 132),
            25 => new Magazine('Courrier International', 1750),
        ];

        // Simule un document déjà emprunté pour vérifier l'affichage des pastilles
        $this->documents[2]->emprunter();
    }

    public function tous(): array
    {
        return $this->documents;
    }

    public function trouver(int $id): ?Document
    {
        return $this->documents[$id] ?? null;
    }
    public function enregistrer(Document $document): Document
    {
        $this->documents[] = $document;
        return $document;
    }
    
    public function mettreAJour(Document $document): void
    {
        $this->documents[$document->getId()] = $document;
    }

    public function supprimer(int $id): void
    {
        unset($this->documents[$id]);
    }
}
