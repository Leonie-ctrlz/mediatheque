<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;

$total = Database::connexion()->query('SELECT COUNT(*) FROM documents')->fetchColumn();

echo "Documents en base : $total" . PHP_EOL;