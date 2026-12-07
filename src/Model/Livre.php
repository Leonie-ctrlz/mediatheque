<?php

declare(strict_types=1);

class Livre
{
    private bool $disponible = true;

    public function __construct(
        private string $titre,
        private string $auteur,
        private string $isbn,
    ) {
        $this->titre = trim($titre);
        $this->auteur = trim($auteur);
        $this->isbn = trim($isbn);

        if ($this->titre === '' || mb_strlen($this->titre) > 200) {
            throw new InvalidArgumentException('Le titre doit contenir entre 1 et 200 caractères.');
        }
        if ($this->auteur === '' || mb_strlen($this->auteur) > 120) {
            throw new InvalidArgumentException("L'auteur doit contenir entre 1 et 120 caractères.");
        }
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function estDisponible(): bool
    {
        return $this->disponible;
    }

    public function emprunter(): void
    {
        if (!$this->disponible) {
            throw new LogicException('Déjà emprunté.');
        }
        $this->disponible = false;
    }

    public function rendre(): void
    {
        $this->disponible = true;
    }

    public function __toString(): string
    {
        $etat = $this->disponible ? 'disponible' : 'emprunté';
        return "{$this->titre} — {$this->auteur} [{$etat}]";
    }
}