<?php

declare(strict_types=1);

class Magazine extends Document
{
    public function __construct(
        string $titre,
        private int $numero,
    ) {
        parent::__construct($titre);

        if (!$this->numero || $this->numero < 0) {
            throw new InvalidArgumentException("Veuillez spécifier un numéro supérieur à 0");
        }
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function __toString(): string
    {
        $etat = $this->disponible ? 'disponible' : 'emprunté';
        return "{$this->getTitre()} n° {$this->numero} [{$etat}]";
    }

    public function dureePret(): int
    {
        return 3;
    }

    public function type(): string
    {
        return 'Magazine';
    }
}