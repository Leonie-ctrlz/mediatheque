<?php

declare(strict_types= 1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use Mediatheque\Model\{Emprunt, Membre, Document};

interface EmpruntRepository
{
    public function enregistrer(Emprunt $emprunt): Emprunt;

    public function enCours(): array;

    public function parMembre(Membre $membre): array;

    public function enRetard(DateTimeImmutable $aujourdhui): array;

    public function trouver(int $id): ?Emprunt;

    public function enCoursPourDocument(Document $document): ?Emprunt;
}