<?php

declare(strict_types= 1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Model\{Document, Membre, Emprunt, LivreNumerique};
use Mediatheque\Exception\{DocumentIndisponibleException, LimiteEmpruntsException, MediathequeException};
use PDO;
class Bibliotheque {
     private array $emprunts = [];

     public function __construct(private ?PDO $pdo = null) {}

     public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        if ($this->pdo !== null && $this->getNombreEmprunts($membre) >= Membre::MAX_EMPRUNTS) {
            throw new LimiteEmpruntsException();
        }
        if (!$document->estDisponible()) {
            throw new DocumentIndisponibleException();
        }

        $emprunt = new Emprunt($document, $membre, $le);

        if ($this->pdo !== null) {
            $this->enregistrerEmpruntEnBase($emprunt, $le);
        }

        $document->emprunter();
        $membre->ajouterEmprunt($document);
        $this->emprunts[] = $emprunt;

        return $emprunt;
    }

     private function enregistrerEmpruntEnBase(Emprunt $emprunt, DateTimeImmutable $le): void {
        $this->pdo->beginTransaction();
        try {
           if(!$emprunt->getDocument() instanceof LivreNumerique) {
                $st = $this->pdo->prepare(
                    "UPDATE documents SET statut = 'emprunte'
                    WHERE id = :id AND statut ='disponible'"
                );
                $st->execute([':id' => $emprunt->getDocument()->getId()]);

                if ($st->rowCount() === 0) {
                    throw new DocumentIndisponibleException();
                }
            }
      

            $st = $this->pdo->prepare(
                'INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le)
                VALUES (:document, :membre, :le, :prevu)'
            );
            $st->execute([
                ':document' => $emprunt->getDocument()->getId(),
                ':membre'   => $emprunt->getMembre()->getId(),
                ':le'       => $le->format('Y-m-d'),
                ':prevu'    => $emprunt->getDateRetourPrevue()->format('Y-m-d'),
            ]);

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function enregistrerRetourEnBase(Emprunt $emprunt, DateTimeImmutable $le): void
{
    $this->pdo->beginTransaction();
    try {
        $st = $this->pdo->prepare(
            'UPDATE emprunts SET rendu_le = :le
             WHERE document_id = :document AND membre_id = :membre AND rendu_le IS NULL'
        );
        $st->execute([
            ':le'       => $le->format('Y-m-d'),
            ':document' => $emprunt->getDocument()->getId(),
            ':membre'   => $emprunt->getMembre()->getId(),
        ]);

        if ($st->rowCount() === 0) {
            throw new MediathequeException("Ce document n'a pas d'emprunt en cours.");
        }

        $st = $this->pdo->prepare(
            "UPDATE documents SET statut = 'disponible' WHERE id = :id"
        );
        $st->execute([':id' => $emprunt->getDocument()->getId()]);

        $this->pdo->commit();
    } catch (\Throwable $e) {
        $this->pdo->rollBack();
        throw $e;
    }
}

     public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void {
        $emprunt->cloturer($le);

        if ($this->pdo !== null) {
            $this->enregistrerRetourEnBase($emprunt, $le);
        }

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

     private function getNombreEmprunts (Membre $membre): int {
        $st = $this->pdo->prepare(
        'SELECT COUNT(*) from emprunts WHERE membre_id = :membre AND rendu_le IS NULL'
        );
        $st->execute([
            ':membre'   => $membre->getId()
        ]);
        return (int) $st->fetchColumn();
    }
}
