<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Document;

interface DocumentRepository
{
    /** @return array<int, Document> */
    public function tous(): array;

    public function trouver(int $id): ?Document;

    public function enregistrer(Document $document): Document;

    public function mettreAJour(Document $document): void;

    public function supprimer(int $id): void;
}
