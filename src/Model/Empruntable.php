<?php
declare(strict_types=1);

namespace Mediatheque\Model;

interface Empruntable
{
    public function emprunter(): void;
    public function rendre(): void;
    public function estDisponible(): bool;
    public function dureePret(): int;
}
?>