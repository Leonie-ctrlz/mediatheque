<?php

declare(strict_types= 1);

abstract class Document implements Empruntable
{
    use Horodate;
    private string $titre;
    private Statut $statut = Statut::Disponible;

    public function __construct(string $titre)
    {
        $this->horodater();
        $this->titre = trim($titre);

        if ($this->titre === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }
        $this->titre = $titre;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getStatut(): Statut
    {
        return $this->statut;
    }

    public function estdisponible(): bool
    {
        return $this->statut === Statut::Disponible;
    }

    public function emprunter(): void
    {
        if ($this->statut === Statut::Emprunte) {
            throw new LogicException("Déjà emprunté");
        }
        $this->statut = Statut::Emprunte;
    }

    public function rendre(): void
    {
        $this->statut = Statut::Disponible;
    }

    public function dureePret(): int
    {
        return static::DUREE_PRET;
    }

    abstract public function type(): string;
}
