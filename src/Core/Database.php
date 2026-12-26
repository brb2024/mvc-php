<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Database
{
    public static function conectar(array $c): PDO
    {
        return new PDO($c["dsn"], $c["user"], $c["pass"], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
}
