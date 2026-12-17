<?php

declare(strict_types=1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Model\{Document, Membre, Emprunt};
use Mediatheque\Exception\{DocumentIndisponibleException, LimiteEmpruntsException};
use Mediatheque\Repository\EmpruntRepository;
use PDO;

class Bibliotheque
{
    public function __construct(private EmpruntRepository $emprunts) {}

    public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        if (count($this->emprunts->parMembre($membre)) >= Membre::MAX_EMPRUNTS) {
            throw new LimiteEmpruntsException();
        }
        if (!$document->estDisponible()) {
            throw new DocumentIndisponibleException();
        }

        $emprunt = $this->emprunts->enregistrer(new Emprunt($document, $membre, $le));

        $document->emprunter();
        $membre->ajouterEmprunt($document);

        return $emprunt;
    }

    public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void
    {
        $emprunt->cloturer($le);

        $this->emprunts->enregistrer($emprunt);

        $emprunt->getDocument()->rendre();
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());
    }

    public function empruntsEnRetard(DateTimeImmutable $au): array
    {
        return $this->emprunts->enRetard($au);
    }
}
