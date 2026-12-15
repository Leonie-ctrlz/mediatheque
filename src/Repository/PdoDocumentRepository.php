<?php

declare(strict_types= 1);

namespace Mediatheque\Repository;
use Mediatheque\Model\Document;
use PDO;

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
}