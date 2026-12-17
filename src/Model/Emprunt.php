<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\EmpruntDejaRenduException;

use LogicException;

use DateTimeImmutable;

class Emprunt
{
    private DateTimeImmutable $dateRetourPrevue;
    private ?DateTimeImmutable $dateRetour = null;

    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function attribuerId(int $id): void
    {
        if ($this->getId() !== null) {
            throw new LogicException('Cet emprunt a déjà un id.');
        }

        $this->id = $id;
    }

    public function __construct(
        private Document $document,
        private Membre $membre,
        private DateTimeImmutable $dateEmprunt
    ) {
        $this->dateRetourPrevue = $dateEmprunt->modify('+' . $document->dureePret() . ' days');
    }

    public function getDocument(): Document
    {
        return $this->document;
    }

    public function getMembre(): Membre
    {
        return $this->membre;
    }

    public function getDateEmprunt(): DateTimeImmutable
    {
        return $this->dateEmprunt;
    }

    public function getDateRetourPrevue(): DateTimeImmutable
    {
        return $this->dateRetourPrevue;
    }

    public function getDateRetour(): ?DateTimeImmutable
    {
        return $this->dateRetour;
    }

    public function estEnCours(): bool
    {
        return $this->dateRetour === null;
    }

    public function cloturer(DateTimeImmutable $le): void
    {
        if ($this->dateRetour !== null) {
            throw new EmpruntDejaRenduException($this->dateRetour);
        }
        $this->dateRetour = $le;
    }

    public function estEnRetard(DateTimeImmutable $au): bool
    {
        return $au->setTime(0, 0) > $this->dateRetourPrevue->setTime(0, 0);
    }

    public function joursDeRetard(DateTimeImmutable $au): int
    {
        if (!$this->estEnRetard($au)) {
            return 0;
        }
        return $this->dateRetourPrevue->setTime(0, 0)->diff($au->setTime(0, 0))->days;
    }
}
