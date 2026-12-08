<?php

declare(strict_types= 1);

abstract class Document implements Empruntable
{
    use Horodate;
    private string $titre;
    protected bool $disponible = true;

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
    public function estdisponible(): bool
    {
        return $this->disponible;
    }

    public function emprunter(): void
    {
        if (!$this->disponible) {
            throw new LogicException("Déjà emprunté");
        }
        $this->disponible = false;
    }

    public function rendre(): void
    {
        $this->disponible = true;   
    }

    abstract public function dureePret(): int;

    abstract public function type(): string;
}
