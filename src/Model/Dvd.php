<?php

declare(strict_types=1);

class Dvd extends Document
{
    public function __construct(
        string $titre,
        private string $realisateur,
        private int $dureeMinutes,
    ) {
        parent::__construct($titre);

        $this->realisateur = trim($realisateur);

        if ($this->realisateur === '' || mb_strlen($this->realisateur) > 120) {
            throw new InvalidArgumentException("Le realisateur doit contenir entre 1 et 120 caractères.");
        }

        if ($this->dureeMinutes < 1 || $this->dureeMinutes > 600) {
            throw new InvalidArgumentException("La durée doit être comprise entre 1 et 600 minutes");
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
        $etat = $this->disponible ? 'disponible' : 'emprunté';
        return "{$this->getTitre()} — {$this->realisateur}, {$this->dureeMinutes} min [{$etat}]";
    }

    public function dureePret(): int
    {
        return 7;
    }

    public function type(): string
    {
        return 'DVD';
    }
}