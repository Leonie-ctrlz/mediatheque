<?php

declare(strict_types= 1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;

use DateTimeImmutable;
use InvalidArgumentException;

abstract class Document implements Empruntable
{
    use Horodate;
    private string $titre;
    private Statut $statut = Statut::Disponible;
    private static array $compteurs = [];
    private string $reference;
    private ?int $id = null;

    public function getId(): ?int{
        return $this->id;
    }

    public function __construct(string $titre)
    {
        $prefix = static::PREFIXE;
        self::$compteurs[$prefix] = (self::$compteurs[$prefix] ?? 0) + 1;
        $this->reference = sprintf('%s-%06d', $prefix, self::$compteurs[$prefix]);

        $this->horodater();
        $this->titre = trim($titre);

        if ($this->titre === '') {
            throw new DonneesInvalidesException('Le titre est obligatoire.');
        }
        $this->titre = $titre;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getStatut(): Statut
    {
        return $this->statut;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function estdisponible(): bool
    {
        return $this->statut === Statut::Disponible;
    }

    public function emprunter(): void
    {
        if ($this->statut === Statut::Emprunte) {
            throw new DocumentIndisponibleException();
        }
        $this->statut = Statut::Emprunte;
    }

    public function rendre(): void
    {
        $this->statut = Statut::Disponible;
    }

    public function dureePret(): int
    {
        return static::DUREE_PRET;
    }

    abstract public function type(): string;

    abstract public function createur(): string;

   public static function depuisTableau(array $donnees): self
{
    $type = $donnees['type'] ?? 'absent';

    $document = match ($type) {
        'livre' => new Livre(
            $donnees['titre'], $donnees['createur'], $donnees['isbn']
        ),
        'livre_numerique' => new LivreNumerique(
            $donnees['titre'], $donnees['createur'], $donnees['isbn']
        ),
        'dvd' => new Dvd(
            $donnees['titre'], $donnees['createur'], (int) $donnees['duree_minutes']
        ),
        'magazine' => new Magazine(
            $donnees['titre'], (int) $donnees['numero']
        ),
        default => throw new DonneesInvalidesException(
            "Type de document inconnu : $type"
        ),
    };

    if (isset($donnees['id'])) {
        $document->id        = (int) $donnees['id'];
        $document->reference = $donnees['reference'];
        $document->statut    = Statut::from($donnees['statut']);
    }

    return $document;
}
}
