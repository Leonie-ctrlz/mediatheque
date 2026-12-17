<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use Mediatheque\Model\{Document, Emprunt, Membre};

class EmpruntsEnMemoire implements EmpruntRepository
{
    private array $emprunts = [];

    public function enregistrer(Emprunt $emprunt): Emprunt
    {
        if ($emprunt->getId() === null) {
            $emprunt->attribuerId(count($this->emprunts) + 1);
        }
        $this->emprunts[$emprunt->getId()] = $emprunt;
        return $emprunt;
    }

    public function enCours(): array
    {
        return array_values(array_filter($this->emprunts, fn(Emprunt $e) => $e->estEnCours()));
    }

    public function parMembre(Membre $membre): array
    {
        return array_values(array_filter($this->enCours(), fn(Emprunt $e) => $e->getMembre() === $membre));
    }

    public function enRetard(DateTimeImmutable $aujourdhui): array
    {
        $retards = array_filter($this->enCours(), fn(Emprunt $e) => $e->estEnRetard($aujourdhui));

        usort($retards, fn(Emprunt $a, Emprunt $b) => $a->getDateRetourPrevue() <=> $b->getDateRetourPrevue());
        return $retards;
    }

    public function trouver(int $id): ?Emprunt
    {
        return $this->emprunts[$id] ?? null;
    }

    public function enCoursPourDocument(Document $document): ?Emprunt
    {
        foreach ($this->enCours() as $emprunt) {
            if ($emprunt->getDocument() === $document) {
                return $emprunt;
            }
        }
        return null;
    }
}
