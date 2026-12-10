<?php

declare(strict_types= 1);

namespace Mediatheque\Exception;

class DocumentIndisponibleException extends MediathequeException {
    public function __construct(string $message ='Déjà emprunté.') {
        parent::__construct($message);
    }
}