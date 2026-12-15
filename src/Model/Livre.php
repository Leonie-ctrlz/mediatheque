<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;

use DateTimeImmutable;
use InvalidArgumentException;

class Livre extends Document
{
    public const DUREE_PRET = 21;
    public const PREFIXE = 'LIV';

    public function __construct(
        string $titre,
        private string $auteur,
        private string $isbn,
        ?string $reference = null,
    ) {
        parent::__construct($titre, $reference);

        $this->auteur = trim($auteur);
        $this->isbn = trim($isbn);

        if ($this->auteur === '' || mb_strlen($this->auteur) > 120) {
            throw new DonneesInvalidesException("L'auteur doit contenir entre 1 et 120 caractères.");
        }
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function __toString(): string
    {
        $etat = $this->getStatut()->libelle();
        return "{$this->getTitre()} — {$this->auteur} [{$etat}]";
    }

    public function type(): string
    {
        return 'Livre';
    }

    public function createur(): string
    {
        return $this->auteur;
    }
}