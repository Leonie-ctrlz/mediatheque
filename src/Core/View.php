<?php

declare(strict_types= 1);

namespace Mediatheque\Core;

class View
{
    public static function render(string $gabarit, array $donnees = []): string
    {
        $dossier = dirname(__DIR__, 2) . '/templates/';
        extract($donnees);

        ob_start();
        require $dossier . $gabarit . '.php';
        $contenu = ob_get_clean();

        ob_start();
        require $dossier . 'layout.php';
        return ob_end_clean();
    }
}