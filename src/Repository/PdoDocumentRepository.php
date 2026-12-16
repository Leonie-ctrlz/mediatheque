<?php

declare(strict_types= 1);

namespace Mediatheque\Repository;
use Mediatheque\Model\{Document, Livre, LivreNumerique, Dvd, Magazine};
use PDO;
use Mediatheque\Exception\DonneesInvalidesException;
use PDOException;

class PdoDocumentRepository implements DocumentRepository {

    public function __construct(private PDO $pdo) {}
    
    public function trouver(int $id): ?Document {
        $st = $this->pdo->prepare('SELECT * FROM documents WHERE id = :id');
        $st->execute([':id'=> $id]);
        $ligne = $st->fetch();
        //return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
        return $ligne ? Document::depuisTableau($ligne) : null;
    }

    public function tous(): array {
        $st = $this->pdo->query('SELECT * FROM documents ORDER BY id');
        $documents = [];
        foreach ($st->fetchAll() as $ligne) {
            //$documents[(int) $ligne['id']] = DocumentFactory::depuisLigne($ligne);
            $documents[(int) $ligne['id']] = Document::depuisTableau($ligne);
        }
        return $documents;
    }

    public function enregistrer(Document $document): Document
    {
        try {
            $st = $this->pdo->prepare(
                'INSERT INTO documents (reference, type, titre, createur, isbn, duree_minutes, numero)
                 VALUES (:reference, :type, :titre, :createur, :isbn, :duree_minutes, :numero)'
            );
            $st->execute([
                ':reference'     => $this->nouvelleReference($document),
                ':type'          => $this->typeEnBase($document),
                ':titre'         => $document->getTitre(),
                ':createur'      => $document instanceof Magazine ? null : $document->createur(),
                ':isbn'          => $document instanceof Livre ? $document->getIsbn() : null,
                ':duree_minutes' => $document instanceof Dvd ? $document->getDureeMinutes() : null,
                ':numero'        => $document instanceof Magazine ? $document->getNumero() : null,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new DonneesInvalidesException('Cette référence est déjà utilisée.');
            }
            throw $e;
        }

        return $this->trouver((int) $this->pdo->lastInsertId());
    }

    private function nouvelleReference(Document $document): string {
        $prefixe = substr($document->getReference(), 0, 3);        

        $st = $this->pdo->prepare('SELECT MAX(reference) FROM documents WHERE reference LIKE :motif');
        $st->execute([':motif' => $prefixe . '-%']);
        $derniere = (string) $st->fetchColumn();                   

        $numero = (int) substr($derniere, 4);                      
        return sprintf('%s-%06d', $prefixe, $numero + 1);  
    } 
    
    private function typeEnBase(Document $document): string {
        return match (true) {
            $document instanceof LivreNumerique => 'livre_numerique',
            $document instanceof Livre          => 'livre',
            $document instanceof Dvd            => 'dvd',
            $document instanceof Magazine       => 'magazine',
            default => throw new \LogicException('Type de document inconnu'),
        };
    }
    public function mettreAJour(Document $document): void {
        $st = $this->pdo->prepare(
            'UPDATE documents
             SET titre = :titre, createur = :createur, isbn = :isbn,
                 duree_minutes = :duree_minutes, numero = :numero
             WHERE id = :id'
        );
        $st->execute([
            ':id'            => $document->getId(),
            ':titre'         => $document->getTitre(),
            ':createur'      => $document instanceof Magazine ? null : $document->createur(),
            ':isbn'          => $document instanceof Livre ? $document->getIsbn() : null,
            ':duree_minutes' => $document instanceof Dvd ? $document->getDureeMinutes() : null,
            ':numero'        => $document instanceof Magazine ? $document->getNumero() : null,
        ]);
    }

    public function supprimer(int $id): void
    {
        $document = $this->trouver($id);
        if ($document !== null && !$document->estDisponible()) {
            throw new DonneesInvalidesException('Ce document est emprunté : il ne peut pas être supprimé.');
        }

        try {
            $st = $this->pdo->prepare('DELETE FROM documents WHERE id = :id');
            $st->execute([':id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new DonneesInvalidesException("Ce document a déjà été emprunté : il ne peut pas être supprimé.");
            }
            throw $e;
        }
    }
}