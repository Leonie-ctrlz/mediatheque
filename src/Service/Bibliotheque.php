<?php

declare(strict_types= 1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Model\{Document, Membre, Emprunt};
use Mediatheque\Exception\{DocumentIndisponibleException, LimiteEmpruntsException};

class Bibliotheque {
     private array $emprunts = [];

     public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt {
        //1.contrôle
         if (!$membre->peutEmprunter()) {
             throw new LimiteEmpruntsException();
         }
         if (!$document->estDisponible()) {
             throw new DocumentIndisponibleException();
         }
        //2.les écritures
         $document->emprunter();
         $membre->ajouterEmprunt($document);
         $emprunt = new Emprunt($document, $membre, $le);
         $this->emprunts[] = $emprunt;

         return $emprunt;
     }

     public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void {
        $emprunt->cloturer($le);
        $emprunt->getDocument()->rendre();
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());
     }

     public function empruntsEnRetard(DateTimeImmutable $au): array {
        $enRetard =[];
        foreach ($this->emprunts as $emprunt) {
            if ($emprunt->estEnCours() && $emprunt->estEnRetard($au)) {
                $enRetard[] = $emprunt;
            }
        }
        return $enRetard;
     }
}
