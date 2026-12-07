<?php

declare(strict_types=1);

class Livre
{
    private string $titre;
    private string $auteur;
    private bool $disponible = true;

    public function __construct(string $titre, string $auteur)
    {
        $titre = trim($titre);
        $auteur = trim($auteur);

        if ($titre === '' || mb_strlen($titre) > 200) {
            throw new InvalidArgumentException('Le titre doit contenir entre 1 et 200 caractères');
        }
        if ($auteur === '' || mb_strlen($auteur) > 120) {
            throw new InvalidArgumentException("L'auteur doit contenir entre 1 et 120 caractère");
        }

        $this->titre = $titre;
        $this->auteur = $auteur;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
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
        if ($this->disponible) {
            throw new LogicException("Ce libre n'est pas emprunté.");
        }
        $this->disponible = true;
    }
}


