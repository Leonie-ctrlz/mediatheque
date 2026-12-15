<?php

declare(strict_types= 1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;

abstract class Document implements Empruntable
{
    // Si les valeurs ne sont pas définit dans les classes filles cela le fait planter pour avoir une erreur directement
    public const DUREE_PRET = 0;
    public const PREFIXE = '';

    use Horodate;
    private string $titre;
    private Statut $statut = Statut::Disponible;
    private static array $compteurs = [];
    private string $reference;
    private ?int $id = null;

    public function getId(): ?int{
        return $this->id;
    }

    public function __construct(string $titre, ?string $reference = null)
    {
        if (static::DUREE_PRET <= 0 || static::PREFIXE === '') {
            throw new \LogicException(static::class . ' doit définir DUREE_PRET et PREFIXE.');
        }

        //1.Valider d'abord
        $this->titre = trim($titre);

        if ($this->titre === "") {
            throw new DonneesInvalidesException('Le titre est obligatoire.');
        }
        $this->horodater();

        //2. La réf
        if ($reference !== null) {
            $this->reference = $reference;
        } else {
            $prefix = static::PREFIXE;
            self::$compteurs[$prefix] = (self::$compteurs[$prefix] ?? 0) + 1;
            $this->reference = sprintf('%s-%06d', $prefix, self::$compteurs[$prefix]);
        }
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

    public function estDisponible(): bool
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
            $donnees['titre'], $donnees['createur'], $donnees['isbn'], $donnees['reference'] ?? null
        ),
        'livre_numerique' => new LivreNumerique(
            $donnees['titre'], $donnees['createur'], $donnees['isbn'], $donnees['reference'] ?? null
        ),
        'dvd' => new Dvd(
            $donnees['titre'], $donnees['createur'], (int) $donnees['duree_minutes'], $donnees['reference'] ?? null
        ),
        'magazine' => new Magazine(
            $donnees['titre'], (int) $donnees['numero'], $donnees['reference'] ?? null
        ),
        default => throw new DonneesInvalidesException(
            "Type de document inconnu : $type"
        ),
    };

    if (isset($donnees['id'])) {
        $document->id        = (int) $donnees['id'];
        $document->statut    = Statut::from($donnees['statut']);
    }

    return $document;
}
}
