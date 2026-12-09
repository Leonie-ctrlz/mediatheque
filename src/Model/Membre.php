<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use DateTimeImmutable;
use InvalidArgumentException;

class Membre
{
    use Horodate;
    private array $emprunts = [];
    public const MAX_EMPRUNTS = 3;
    
    public function __construct(
        private string $nom,
        private string $email,
    ) {
        $this->horodater();
        $this->nom = trim($nom);
        $this->email = trim($email);

        if ($this->nom === '' || mb_strlen($this->nom) > 20) {
            throw new InvalidArgumentException('Le nom doit contenir entre 1 et 20 caractères.');
        }
        
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false ) {
            throw new InvalidArgumentException("Email invalide : {$this->email}");
        }
    }

    public function ajouterEmprunt(Empruntable $document): void
    {
        if (count($this->emprunts) >= self::MAX_EMPRUNTS) {
            throw new \LogicException('Limite de ' . self::MAX_EMPRUNTS . ' emprunts atteinte.');
        } else {
            $document->emprunter();
            $this->emprunts[] = $document;
        }
    }

    public function retirerEmprunt(Empruntable $document): void
    {
        $position = array_search($document, $this->emprunts, true);

        if ($position !== false)
        {
            $document->rendre();
            array_splice($this->emprunts, $position, 1);
        } else {
            throw new \LogicException("Ce document n'est pas dans vos emprunts");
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