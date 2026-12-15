<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;

use DateTimeImmutable;
use InvalidArgumentException;

class Dvd extends Document
{
    public const DUREE_PRET = 7;
    public const PREFIXE = 'DVD';

    public function __construct(
        string $titre,
        private string $realisateur,
        private int $dureeMinutes,
        ?string $reference = null,
    ) {
        parent::__construct($titre, $reference);

        $this->realisateur = trim($realisateur);

        if ($this->realisateur === '' || mb_strlen($this->realisateur) > 120) {
            throw new DonneesInvalidesException("Le realisateur doit contenir entre 1 et 120 caractères.");
        }

        if ($this->dureeMinutes < 1 || $this->dureeMinutes > 600) {
            throw new DonneesInvalidesException("La durée doit être comprise entre 1 et 600 minutes");
        }
    }

    public function getRealisateur(): string
    {
        return $this->realisateur;
    }

    public function getDureeMinutes(): int
    {
        return $this->dureeMinutes;
    }

    public function __toString(): string
    {
        $etat = $this->getStatut()->libelle();
        return "{$this->getTitre()} — {$this->realisateur}, {$this->dureeMinutes} min [{$etat}]";
    }

    public function type(): string
    {
        return 'DVD';
    }
    public function createur(): string
    {
        return $this->realisateur;
    }
}