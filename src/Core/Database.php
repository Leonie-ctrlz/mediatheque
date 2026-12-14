<?php

declare(strict_types= 1);

namespace Mediatheque\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;
    private function __construct() { }

    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            $env = parse_ini_file(dirname(__DIR__, 2) . '/.env');
            $dsn = 'mysql:host=' . $env['DB_HOTE'] . ';dbname=' . $env['DB_BASE'] . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, $env['DB_UTILISATEUR'], $env['DB_MOT_DE_PASSE'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}