<?php

declare(strict_types= 1);

namespace Mediatheque\Exception;

class MembreInconnuException extends MediathequeException {
    public function __construct(string $message ='Adhérent introuvable.') {
        parent::__construct($message);
    }
}