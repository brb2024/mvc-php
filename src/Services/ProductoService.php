<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductoRepository;

final class ProductoService
{
    public function __construct(private readonly ProductoRepository $repo) {}

    public function listar(): array
    {
        return $this->repo->todos();
    }
}
