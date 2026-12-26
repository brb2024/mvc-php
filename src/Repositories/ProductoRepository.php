<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ProductoRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function todos(): array
    {
        return $this->pdo->query("SELECT * FROM productos")->fetchAll();
    }
}
