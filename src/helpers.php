<?php

declare(strict_types= 1);

namespace Mediatheque\Core;

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}