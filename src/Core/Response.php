<?php

declare(strict_types=1);

namespace Mediatheque\Core;

class Response
{
    public static function redirect(string $url): string
    {
        header('location: ' . $url, true, 303);
        return '';
    }
}
