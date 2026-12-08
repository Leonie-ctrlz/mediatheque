<?php
interface Empruntable
{
    public function emprunter(): void;
    public function rendre(): void;
    public function estDisponible(): bool;
    public function dureePret(): int;
}
?>