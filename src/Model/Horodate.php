<?php

trait Horodate
{
    private DateTimeImmutable $creeLe;
    public function getCreeLe(): DateTimeImmutable
    {
        return $this->creeLe;
    }
    private function horodater(): void
    {
        $this->creeLe = new DateTimeImmutable();
    }
}
