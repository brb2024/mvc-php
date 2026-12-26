<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Exceptions\ValidacionException;
use App\Services\ProductoService;

final class ProductoController
{
    public function __construct(private readonly ProductoService $service) {}

    public function index(): void
    {
        $mensaje = $_SESSION["mensaje"] ?? null;
        unset($_SESSION["mensaje"]);

        View::render("/productos/index", [
            "productos" => $this->service->listar(),
            "mensaje" => $mensaje,
        ]);
    }
}
