<?php

declare(strict_types=1);

namespace Mediatheque\Tests\Unit;

use DateTimeImmutable;
use Mediatheque\Exception\EmpruntDejaRenduException;
use Mediatheque\Model\{Document, Dvd, Emprunt, Livre, Magazine, Membre};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EmpruntTest extends TestCase
{
    // Tous les emprunts commencent le 03/03/2026 : la date est fixée, jamais « maintenant »
    private function emprunter(Document $document): Emprunt
    {
        return new Emprunt(
            $document,
            new Membre('Awa', 'awa@exemple.fr'),
            new DateTimeImmutable('2026-03-03')
        );
    }

    private function emprunterUnLivre(): Emprunt
    {
        return $this->emprunter(new Livre('Dune', 'Frank Herbert', '9782266320481'));
    }

    // RG-04
    #[DataProvider('echeancesParType')]
    public function testLaDateDeRetourPrevueDependDuType(Document $document, string $dateAttendue): void
    {
        $emprunt = $this->emprunter($document);

        $this->assertSame($dateAttendue, $emprunt->getDateRetourPrevue()->format('Y-m-d'));
    }

    public static function echeancesParType(): array
    {
        return [
            'livre : + 21 jours'   => [new Livre('Dune', 'Frank Herbert', '9782266320481'), '2026-03-24'],
            'dvd : + 7 jours'      => [new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125), '2026-03-10'],
            'magazine : + 3 jours' => [new Magazine('Revue Horizons', 12), '2026-03-06'],
        ];
    }

    // RG-05 : on compare les jours, pas les heures
    public function testLeJourDeLEcheanceNEstPasEnRetard(): void
    {
        $emprunt = $this->emprunterUnLivre();
        $soirDeLEcheance = new DateTimeImmutable('2026-03-24 23:30');

        $this->assertFalse($emprunt->estEnRetard($soirDeLEcheance));
        $this->assertSame(0, $emprunt->joursDeRetard($soirDeLEcheance));
    }

    // RG-05
    public function testLeLendemainEstEnRetard(): void
    {
        $emprunt = $this->emprunterUnLivre();
        $lendemainMatin = new DateTimeImmutable('2026-03-25 08:00');

        $this->assertTrue($emprunt->estEnRetard($lendemainMatin));
        $this->assertSame(1, $emprunt->joursDeRetard($lendemainMatin));
    }

    // RG-03
    public function testUnDoubleRetourEstRefuse(): void
    {
        // ÉTANT DONNÉ un emprunt déjà rendu le 10/03
        $emprunt = $this->emprunterUnLivre();
        $emprunt->cloturer(new DateTimeImmutable('2026-03-10'));

        // ALORS une exception qui rappelle la date du premier retour est attendue
        $this->expectException(EmpruntDejaRenduException::class);
        $this->expectExceptionMessage('Ce document a déjà été rendu le 10/03/2026.');

        // QUAND on le rend une deuxième fois
        $emprunt->cloturer(new DateTimeImmutable('2026-03-11'));
    }
}
