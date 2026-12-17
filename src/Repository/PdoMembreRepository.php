<?php

declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Membre;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Exception\DonneesInvalidesException;
use PDO;
use PDOException;

class PdoMembreRepository implements MembreRepository
{
    public function __construct(private PDO $pdo) {}

    public function trouver(int $id): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();
        //return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
        return $ligne ? Membre::depuisTableau($ligne) : null;
    }

    public function trouverParCarte(string $numero_carte): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE numero_carte = :numero_carte');
        $st->execute([':numero_carte' => $numero_carte]);
        $ligne = $st->fetch();
        //return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
        return $ligne ? Membre::depuisTableau($ligne) : null;
    }

    public function enregistrer(Membre $membre): Membre
    {
        try {
            $st = $this->pdo->prepare(
                'INSERT INTO membres (numero_carte, nom, email) VALUES (:numero_carte, :nom, :email)'
            );
            $st->execute([
                ':numero_carte' => $membre->getNumeroCarte() ?? $this->nouveauNumeroCarte(),
                ':nom'          => $membre->getNom(),
                ':email'        => $membre->getEmail()
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new DonneesInvalidesException('Cette adresse est déjà utilisée.');
            }
            throw $e;
        }
        return $this->trouver((int) $this->pdo->lastInsertId());
    }

    public function tous(): array
    {
        $st = $this->pdo->query('SELECT * FROM membres ORDER BY nom');
        $membres = [];
        foreach ($st->fetchAll() as $ligne) {
            $membres[] = Membre::depuisTableau($ligne);
        }
        return $membres;
    }

    private function nouveauNumeroCarte(): string
    {
        $annee = (int) date('Y');

        $st = $this->pdo->prepare(
            'SELECT MAX(numero_carte) FROM membres WHERE numero_carte LIKE :motif'
        );
        $st->execute([':motif' => 'MQV-' . $annee . '-%']);
        $dernier = (int) substr((string) $st->fetchColumn(), -5);

        return sprintf('MQV-%d-%05d', $annee, $dernier + 1);
    }
}
