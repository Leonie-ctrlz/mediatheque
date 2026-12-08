<?php

declare(strict_types=1);

class Livre extends Document
{
    public function __construct(
        string $titre,
        private string $auteur,
        private string $isbn,
    ) {
        parent::__construct($titre);

        $this->auteur = trim($auteur);
        $this->isbn = trim($isbn);

        if ($this->auteur === '' || mb_strlen($this->auteur) > 120) {
            throw new InvalidArgumentException("L'auteur doit contenir entre 1 et 120 caractères.");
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
        $etat = $this->disponible ? 'disponible' : 'emprunté';
        return "{$this->getTitre()} — {$this->auteur} [{$etat}]";
    }

    public function dureePret(): int
    {
        return 21;
    }

    public function type(): string
    {
        return 'Livre';
    }
}