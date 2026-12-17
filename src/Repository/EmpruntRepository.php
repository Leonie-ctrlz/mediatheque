<?php

declare(strict_types= 1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use Mediatheque\Model\{Emprunt, Membre};
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Exception\DonneesInvalidesException;

interface EmpruntRepository
{
    public function enregistrer(Emprunt $emprunt): Emprunt;

    public function enCours(): array;

    public function parMembre(Membre $membre): array;

    public function enRetard(DateTimeImmutable $aujourdhui): array;

    
}