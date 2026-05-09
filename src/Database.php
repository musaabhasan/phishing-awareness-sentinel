<?php

declare(strict_types=1);

namespace Sentinel;

use PDO;
use PDOException;

final class Database
{
    public static function connect(): ?PDO
    {
        $host = Config::get('MYSQL_HOST', '127.0.0.1');
        $port = Config::get('MYSQL_PORT', '3306');
        $db = Config::get('MYSQL_DATABASE', 'phishing_awareness_sentinel');
        $user = Config::get('MYSQL_USER', 'sentinel');
        $password = Config::get('MYSQL_PASSWORD', '');

        try {
            return new PDO(
                "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException) {
            return null;
        }
    }
}
