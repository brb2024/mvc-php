<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $vista, array $datos = []): void
    {
        extract($datos, EXTR_SKIP);
        $base = __DIR__ . "/../../views";

        ob_start();
        require $base . $vista . ".php";
        $contenido = ob_get_clean();

        require $base . "/layouts/main.php";
    }
}
