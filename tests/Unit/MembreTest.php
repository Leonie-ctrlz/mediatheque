<?php

declare(strict_types=1);

namespace Mediatheque\Tests\Unit;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Model\Membre;
use PHPUnit\Framework\TestCase;

class MembreTest extends TestCase
{
    // EF-ADH-01
    public function testLEmailInvalideEstRefuse(): void
    {
        $this->expectException(DonneesInvalidesException::class);
        $this->expectExceptionMessage('Email invalide : pas-un-email');

        new Membre('Awa', 'pas-un-email');
    }

    // EF-ADH-01
    public function testUnNomVideEstRefuse(): void
    {
        $this->expectException(DonneesInvalidesException::class);

        new Membre('   ', 'awa@exemple.fr');
    }
}
