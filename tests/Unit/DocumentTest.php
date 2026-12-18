<?php

declare(strict_types=1);

namespace Mediatheque\Tests\Unit;

use Mediatheque\Exception\{DocumentIndisponibleException, DonneesInvalidesException};
use Mediatheque\Model\{Document, Dvd, Livre, LivreNumerique, Magazine};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DocumentTest extends TestCase
{
    public function testUnLivreNeufEstDisponible(): void
    {
        $livre = new Livre('Dune', 'Frank Herbert', '9782266320481');

        $this->assertTrue($livre->estDisponible());
    }

    // RG-01 : le test est lancé une fois par ligne du fournisseur de données
    #[DataProvider('dureesParType')]
    public function testLaDureeDePretDependDuType(Document $document, int $dureeAttendue): void
    {
        $this->assertSame($dureeAttendue, $document->dureePret());
    }

    public static function dureesParType(): array
    {
        return [
            'livre'           => [new Livre('Dune', 'Frank Herbert', '9782266320481'), 21],
            'dvd'             => [new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125), 7],
            'magazine'        => [new Magazine('Revue Horizons', 12), 3],
            'livre numérique' => [new LivreNumerique('Initiation à PHP', 'A. Chariete', '9782000000000'), 21],
        ];
    }

    // RG-03
    public function testUnDocumentEmprunteNePeutPasEtreEmprunteDeNouveau(): void
    {
        // ÉTANT DONNÉ un livre déjà emprunté
        $livre = new Livre('Dune', 'Frank Herbert', '9782266320481');
        $livre->emprunter();

        // ALORS une exception est attendue (à annoncer AVANT l'appel)
        $this->expectException(DocumentIndisponibleException::class);
        $this->expectExceptionMessage('Déjà emprunté.');

        // QUAND on l'emprunte une deuxième fois
        $livre->emprunter();
    }

    public function testUnDocumentRenduRedevientDisponible(): void
    {
        $livre = new Livre('Dune', 'Frank Herbert', '9782266320481');

        $livre->emprunter();
        $this->assertFalse($livre->estDisponible());

        $livre->rendre();
        $this->assertTrue($livre->estDisponible());
    }

    // Le compteur est partagé entre les tests : on vérifie le format, pas le numéro exact
    public function testLaReferenceRespecteLeFormat(): void
    {
        $livre = new Livre('Dune', 'Frank Herbert', '9782266320481');

        $this->assertMatchesRegularExpression('/^LIV-\d{6}$/', $livre->getReference());
    }

    // EF-CAT-03 : le titre ne contient que des espaces, il est vide après trim()
    public function testUnTitreVideEstRefuse(): void
    {
        $this->expectException(DonneesInvalidesException::class);
        $this->expectExceptionMessage('Le titre est obligatoire.');

        new Livre('   ', 'Frank Herbert', '9782266320481');
    }

    // EF-CAT-03
    public function testLaFabriqueCreeLeBonType(): void
    {
        $document = Document::depuisTableau([
            'type'          => 'dvd',
            'titre'         => 'Le Voyage de Chihiro',
            'createur'      => 'Hayao Miyazaki',
            'duree_minutes' => 125,
        ]);

        $this->assertInstanceOf(Dvd::class, $document);
    }

    // EF-CAT-03
    public function testLaFabriqueRefuseUnTypeInconnu(): void
    {
        $this->expectException(DonneesInvalidesException::class);
        $this->expectExceptionMessage('Type de document inconnu : jeu');

        Document::depuisTableau(['type' => 'jeu', 'titre' => 'Catan']);
    }
}
