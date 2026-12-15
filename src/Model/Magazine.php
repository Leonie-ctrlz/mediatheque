<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;

use DateTimeImmutable;
use InvalidArgumentException;

class Magazine extends Document
{
    public const DUREE_PRET = 3;
    public const PREFIXE = 'MAG';

    public function __construct(
        string $titre,
        private int $numero,
        ?string $reference = null,
    ) {
        parent::__construct($titre, $reference);

        if (!$this->numero || $this->numero < 0) {
            throw new DonneesInvalidesException("Veuillez spécifier un numéro supérieur à 0");
        }
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function __toString(): string
    {
        $etat = $this->getStatut()->libelle();
        return "{$this->getTitre()} n° {$this->numero} [{$etat}]";
    }

    public function type(): string
    {
        return 'Magazine';
    }

    public function createur(): string
    {
        return '-';
    }
}