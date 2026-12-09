<?php

declare(strict_types=1);

namespace Mediatheque\Model;

class LivreNumerique extends Livre
{
    public function emprunter(): void
    {
      // Rien à faire : un livre numérique reste toujours disponible (RG-03) 
    }

    public function rendre(): void
    {
       // Rien à faire non plus
    }
    
    public function estDisponible(): bool
    {
      return true;
    }    


    public function type(): string
    {
        return 'Livre numérique';
    }
}