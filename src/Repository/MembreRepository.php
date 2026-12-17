<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Membre;
use PDO;

interface MembreRepository
{

    public function trouver(int $id): ?Membre;

    public function trouverParCarte(string $numero_carte): ?Membre;

    public function enregistrer(Membre $membre): Membre;

    public function tous(): array;
}
