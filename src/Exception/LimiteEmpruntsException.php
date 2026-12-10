<?php
declare(strict_types= 1);

namespace Mediatheque\Exception;
use Mediatheque\Model\Membre;
class LimiteEmpruntsException extends MediathequeException {
    public function __construct() {
        parent::__construct("Limite de " . Membre::MAX_EMPRUNTS . " emprunts atteinte.");
    }
}