<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;

$total = Database::connexion()->query('SELECT COUNT(*) FROM documents')->fetchColumn();

echo "Documents en base : $total" . PHP_EOL;

use Mediatheque\Repository\PdoDocumentRepository;

$depot = new PdoDocumentRepository(Database::connexion());

echo count($depot->tous()) . ' documents lus' . PHP_EOL;
echo $depot->trouver(3) . PHP_EOL;
echo $depot->trouver(9) . PHP_EOL;
var_dump($depot->trouver(9999));