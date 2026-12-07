<?php

declare(strict_types=1);

class Membre
{
    private array $emprunts = [];
    public const MAX_EMPRUNTS = 3;

    public function __construct(
        private string $nom,
        private string $email,
    ) {
        $this->nom = trim($nom);
        $this->email = trim($email);

        if ($this->nom === '' || mb_strlen($this->nom) > 20) {
            throw new InvalidArgumentException('Le nom doit contenir entre 1 et 20 caractères.');
        }
        
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false ) {
            throw new InvalidArgumentException("Email invalide : {$this->email}");
        }
    }

    public function ajouterEmprunt(Livre $livre): void
    {
        if (count($this->emprunts) >= self::MAX_EMPRUNTS) {
            throw new LogicException('Limite de ' . self::MAX_EMPRUNTS . 'emprunts atteinte.');
        } else {
            $livre->emprunter();
            $this->emprunts[] = $livre;
        }
    }

    public function retirerEmprunt(Livre $livre): void
    {
        $position = array_search($livre, $this->emprunts, true);

        if ($position !== false)
        {
            $livre->rendre();
            array_splice($this->emprunts, $position, 1);
        } else {
            throw new LogicException("Ce livre n'est pas dans vos emprunts");
        }
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getEmprunts(): array
    {
        return $this->emprunts;
    }

    public function nombreEmprunts(): int
    {
        return count($this->emprunts);
    }
}