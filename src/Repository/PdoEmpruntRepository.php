<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\{Document, Emprunt, LivreNumerique, Membre};
use Mediatheque\Exception\{MediathequeException, MembreInconnuException, DocumentIndisponibleException};
use LogicException;
use PDO;
use PDOException;
use DateTimeImmutable;
use Throwable;

class PdoEmpruntRepository implements EmpruntRepository
{
    public function __construct(private PDO $pdo, private DocumentRepository $documents, private MembreRepository $membres) {}

    public function enregistrer(Emprunt $emprunt): Emprunt
    {
        if ($emprunt->getDocument()->getId() === null || $emprunt->getMembre()->getId() === null) {
            throw new LogicException("Le document ou le membre n'a pas d'id");
        }

        $demarre = !$this->pdo->inTransaction();
        if ($demarre) {
            $this->pdo->beginTransaction();
        }

        try {
            if ($emprunt->getId() === null) {
                $this->insererEmprunt($emprunt);
            } else {
                $this->enregistrerRetour($emprunt);
            }
            if ($demarre) {
                $this->pdo->commit();
            }
        } catch (Throwable $e) {
            if ($demarre) {
                $this->pdo->rollBack();
            }
            throw $this->traduireErreur($e);
        }
        return $emprunt;
    }

    public function enCours(): array
    {
        $st = $this->pdo->prepare('SELECT * FROM emprunts WHERE rendu_le IS NULL');
        $st->execute();
        $emprunts = [];
        foreach ($st->fetchAll() as $ligne) {
            $emprunt = $this->construireEmprunt($ligne);
            $emprunts[] = $emprunt;
        }
        return $emprunts;
    }

    public function parMembre(Membre $membre): array
    {
        if ($membre->getId() === null) {
            throw new LogicException("Le membre n'a pas d'id");
        }

        $st = $this->pdo->prepare('SELECT * FROM emprunts WHERE membre_id = :membre_id AND rendu_le IS NULL');
        $st->execute([
            ':membre_id' => $membre->getId()
        ]);
        $emprunts = [];
        foreach ($st->fetchAll() as $ligne) {
            $emprunt = $this->construireEmprunt($ligne, $membre);
            $emprunts[] = $emprunt;
        }
        return $emprunts;
    }

    public function enRetard(DateTimeImmutable $aujourdhui): array
    {
        $st = $this->pdo->prepare(
            '
        SELECT e.*, m.nom, m.email, d.titre
        FROM emprunts e
        JOIN membres m ON m.id = e.membre_id
        JOIN documents d ON d.id = e.document_id
        WHERE e.rendu_le IS NULL
        AND e.retour_prevu_le < :aujourdhui
        ORDER BY e.retour_prevu_le ASC'
        );
        $st->execute([':aujourdhui' => $aujourdhui->format('Y-m-d')]);

        $emprunts = [];
        foreach ($st->fetchAll() as $ligne) {
            $emprunts[] = $this->construireEmprunt($ligne);
        }
        return $emprunts;
    }

    public function trouver(int $id): ?Emprunt
    {
        $st = $this->pdo->prepare('SELECT * FROM emprunts WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        return $ligne ? $this->construireEmprunt($ligne) : null;
    }

    public function enCoursPourDocument(Document $document): ?Emprunt
    {
        $st = $this->pdo->prepare(
            'SELECT * FROM emprunts WHERE document_id = :id AND rendu_le IS NULL LIMIT 1'
        );
        $st->execute([':id' => $document->getId()]);
        $ligne = $st->fetch();

        return $ligne ? $this->construireEmprunt($ligne) : null;
    }

    private function construireEmprunt(array $ligne, ?Membre $membre = null): Emprunt
    {
        $document = $this->documents->trouver((int) $ligne['document_id']);
        $membre = $membre ?? $this->membres->trouver((int) $ligne['membre_id']);
        $emprunt = new Emprunt($document, $membre, new DateTimeImmutable($ligne['emprunte_le']));
        $emprunt->attribuerId((int) $ligne['id']);

        return $emprunt;
    }

    private function insererEmprunt(Emprunt $emprunt): void
    {
        $document = $emprunt->getDocument();

        if (!$document instanceof LivreNumerique) {
            $st = $this->pdo->prepare(
                "UPDATE documents SET statut = 'emprunte'
                 WHERE id = :id AND statut = 'disponible'"
            );
            $st->execute([':id' => $document->getId()]);

            if ($st->rowCount() === 0) {
                throw new DocumentIndisponibleException();
            }
        }

        $st = $this->pdo->prepare(
            "INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le, numerique)
             VALUES (:document_id, :membre_id, :emprunte_le, :retour_prevu_le, :numerique)"
        );
        $st->execute([
            ':document_id'     => $document->getId(),
            ':membre_id'       => $emprunt->getMembre()->getId(),
            ':emprunte_le'     => $emprunt->getDateEmprunt()->format('Y-m-d'),
            ':retour_prevu_le' => $emprunt->getDateRetourPrevue()->format('Y-m-d'),
            ':numerique'       => (int) ($document instanceof LivreNumerique)
        ]);

        $emprunt->attribuerId((int) $this->pdo->lastInsertId());
    }

    private function enregistrerRetour(Emprunt $emprunt): void
    {
        if ($emprunt->getDateRetour() === null) {
            throw new LogicException("L'emprunt doit être clôturé avant d'enregistrer son retour.");
        }

        $st = $this->pdo->prepare(
            "UPDATE emprunts SET rendu_le = :le 
            WHERE id = :id AND rendu_le IS NULL"
        );
        $st->execute([
            ':le' => $emprunt->getDateRetour()->format('Y-m-d'),
            ':id' => $emprunt->getId()
        ]);

        if ($st->rowCount() === 0) {
            throw new MediathequeException("Cet emprunt n'est pas en cours.");
        }

        $st = $this->pdo->prepare(
            "UPDATE documents SET statut = 'disponible'
             WHERE id = :id"
        );
        $st->execute([':id' => $emprunt->getDocument()->getId()]);
    }

    private function traduireErreur(Throwable $e): Throwable
    {
        if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            return new DocumentIndisponibleException();
        }

        if ($e instanceof PDOException && $e->getCode() === '23000' && ($e->errorInfo[1] ?? null) === 1452) {
            if (str_contains($e->getMessage(), 'fk_emprunts_membre')) {
                return new MembreInconnuException();
            }
            if (str_contains($e->getMessage(), 'fk_emprunts_document')) {
                return new DocumentIndisponibleException('Document introuvable.');
            }
        }
        return $e;
    }
}
