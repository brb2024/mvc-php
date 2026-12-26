<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $rutas = [];

    public function get(string $uri, callable $accion): void
    {
        $this->rutas["GET"]["$uri"] = $accion;
    }

    public function dispatch(string $metodo, string $uri): void
    {
        $accion = $this->rutas[$metodo][$uri] ?? null;

        if ($accion === null) {
            http_response_code(404);
            echo "Pagina no encontrada";
            return;
        }

        $accion();
    }
}