<?php

declare(strict_types=1);

namespace Mediatheque\Tests\Unit;

use DateTimeImmutable;
use Mediatheque\Exception\{DocumentIndisponibleException, EmpruntDejaRenduException, LimiteEmpruntsException};
use Mediatheque\Model\{Livre, LivreNumerique, Membre};
use Mediatheque\Repository\EmpruntsEnMemoire;
use Mediatheque\Service\Bibliotheque;
use PHPUnit\Framework\TestCase;

class BibliothequeTest extends TestCase
{
    private EmpruntsEnMemoire $emprunts;
    private Bibliotheque $bibliotheque;
    private Membre $awa;
    private DateTimeImmutable $le;

    // Relancé avant CHAQUE test : chacun repart de zéro
    protected function setUp(): void
    {
        $this->emprunts     = new EmpruntsEnMemoire();
        $this->bibliotheque = new Bibliotheque($this->emprunts);
        $this->awa = new Membre('Awa', 'awa@exemple.fr');
        $this->le  = new DateTimeImmutable('2026-03-03');
    }

    private function livre(string $titre): Livre
    {
        return new Livre($titre, 'Auteur', '9782266320481');
    }

    // RG-02
    public function testLaQuatriemeEmpruntEstRefuse(): void
    {
        // ÉTANT DONNÉ un membre qui a déjà trois emprunts
        foreach (['Un', 'Deux', 'Trois'] as $titre) {
            $this->bibliotheque->emprunter($this->awa, $this->livre($titre), $this->le);
        }
        $quatrieme = $this->livre('Quatre');

        // QUAND il en tente un quatrième, ALORS il est refusé...
        try {
            $this->bibliotheque->emprunter($this->awa, $quatrieme, $this->le);
            $this->fail('Le 4e emprunt aurait dû être refusé.');
        } catch (LimiteEmpruntsException $e) {
            // ... et le document reste disponible
            $this->assertTrue($quatrieme->estDisponible());
        }
    }

    // RG-02 : rendre un document libère une place
    public function testUnRetourPermetUnNouvelEmprunt(): void
    {
        // ÉTANT DONNÉ un membre à sa limite de trois emprunts
        $premier = $this->bibliotheque->emprunter($this->awa, $this->livre('Un'), $this->le);
        $this->bibliotheque->emprunter($this->awa, $this->livre('Deux'), $this->le);
        $this->bibliotheque->emprunter($this->awa, $this->livre('Trois'), $this->le);

        // QUAND il rend un document
        $this->bibliotheque->rendre($premier, new DateTimeImmutable('2026-03-10'));

        // ALORS il peut en emprunter un autre
        $quatrieme = $this->livre('Quatre');
        $this->bibliotheque->emprunter($this->awa, $quatrieme, new DateTimeImmutable('2026-03-10'));
        $this->assertFalse($quatrieme->estDisponible());
    }

    // RG-03
    public function testUnDocumentDejaEmprunteEstRefuse(): void
    {
        // ÉTANT DONNÉ un livre emprunté par Awa
        $livre = $this->livre('Dune');
        $this->bibliotheque->emprunter($this->awa, $livre, $this->le);

        // QUAND Malik veut le même, ALORS il est refusé...
        $malik = new Membre('Malik', 'malik@exemple.fr');
        try {
            $this->bibliotheque->emprunter($malik, $livre, $this->le);
            $this->fail('Le document est déjà emprunté, il aurait dû être refusé.');
        } catch (DocumentIndisponibleException $e) {
            $this->assertSame('Déjà emprunté.', $e->getMessage());
            // ... et aucun emprunt n'est enregistré pour lui
            $this->assertSame([], $this->emprunts->parMembre($malik));
        }
    }

    // RG-03 : un livre numérique n'est jamais indisponible
    public function testLeLivreNumeriqueResteDisponible(): void
    {
        $ebook = new LivreNumerique('Initiation à PHP', 'A. Chariete', '9782000000000');
        $malik = new Membre('Malik', 'malik@exemple.fr');

        // QUAND deux membres l'empruntent à la suite (aucune exception attendue)
        $this->bibliotheque->emprunter($this->awa, $ebook, $this->le);
        $this->bibliotheque->emprunter($malik, $ebook, $this->le);

        // ALORS il est toujours disponible
        $this->assertTrue($ebook->estDisponible());
    }

    public function testUnRetourRendLeDocumentDisponible(): void
    {
        $livre   = $this->livre('Dune');
        $emprunt = $this->bibliotheque->emprunter($this->awa, $livre, $this->le);

        $this->bibliotheque->rendre($emprunt, new DateTimeImmutable('2026-03-10'));

        $this->assertTrue($livre->estDisponible());
        $this->assertFalse($emprunt->estEnCours());
    }

    // RG-03
    public function testUnDoubleRetourEstRefuse(): void
    {
        $emprunt = $this->bibliotheque->emprunter($this->awa, $this->livre('Dune'), $this->le);
        $this->bibliotheque->rendre($emprunt, new DateTimeImmutable('2026-03-10'));

        $this->expectException(EmpruntDejaRenduException::class);

        $this->bibliotheque->rendre($emprunt, new DateTimeImmutable('2026-03-11'));
    }

    // RG-05 : seuls les emprunts en cours ET en retard sont listés
    public function testLaListeDesRetardsIgnoreLesDocumentsRendus(): void
    {
        // ÉTANT DONNÉ deux livres à rendre le 24/03, dont un déjà rendu
        $enRetard = $this->bibliotheque->emprunter($this->awa, $this->livre('En retard'), $this->le);
        $rendu    = $this->bibliotheque->emprunter($this->awa, $this->livre('Rendu'), $this->le);
        $this->bibliotheque->rendre($rendu, new DateTimeImmutable('2026-03-10'));

        // QUAND on demande les retards le 25/03
        $retards = $this->bibliotheque->empruntsEnRetard(new DateTimeImmutable('2026-03-25'));

        // ALORS seul le livre non rendu apparaît
        $this->assertSame([$enRetard], $retards);
    }
}
