<?php

declare(strict_types=1);

namespace Mediatheque\Core;

class Flash
{
    public static function succes(string $message): void
    {
        $_SESSION['flash'] = ['type' => 'succes', 'message' => $message];
    }

    public static function erreur(string $message): void
    {
        $_SESSION['flash'] = ['type' => 'erreur', 'message' => $message];
    }

    public static function lire(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $flash;
    }
}
