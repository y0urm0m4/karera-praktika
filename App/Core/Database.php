<?php

namespace App\Core;

use PDO;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $password = getenv('KARERA_DB_PASSWORD');
        if ($password === false || $password === '') {
            throw new RuntimeException('Задайте KARERA_DB_PASSWORD перед запуском PHP.');
        }

        self::$connection = new PDO(
            'pgsql:host=127.0.0.1;port=5432;dbname=karera_praktika',
            'postgres',
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return self::$connection;
    }
}

