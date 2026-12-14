<?php

declare(strict_types= 1);

namespace Mediatheque\Repository;
use Mediatheque\Model\Membre;
use PDO;

class PdoMembreRepository {
    public function __construct(private PDO $pdo) {}
    public function trouver(int $id): ?Membre {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE id = :id');
        $st->execute([':id'=> $id]);
        $ligne = $st->fetch();
        //return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
        return $ligne ? Membre::depuisTableau($ligne) : null;
    }
}

   