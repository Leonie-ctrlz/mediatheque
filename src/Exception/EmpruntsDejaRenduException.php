<?php

declare(strict_types= 1);

namespace Mediatheque\Exception;

class EmpruntsDejaRenduException extends MediathequeException {
    public function __construct(\DateTimeImmutable $dateRendu) {
        parent::__construct("Emprunts déjà rendu le " . $dateRendu->format('d/m/Y H:i:s') . ".");
    }
}