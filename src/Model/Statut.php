<?php

declare(strict_types=1);

namespace Mediatheque\Model;

enum Statut: string
{
    case Disponible = 'disponible';
    case Emprunte = 'emprunte';

    public function libelle(): string
    {
        return match ($this) {
            self::Disponible => 'Disponible',
            self::Emprunte => 'Emprunté',
        };
    }
}

?>