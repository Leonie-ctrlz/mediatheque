<?php

declare(strict_types= 1);

namespace Mediatheque\Exception;

class EmpruntDejaRenduException extends MediathequeException {
    public function __construct(\DateTimeImmutable $dateRendu) {
        parent::__construct("Ce document a déjà été rendu le " . $dateRendu->format('d/m/Y') . ".");
    }
}