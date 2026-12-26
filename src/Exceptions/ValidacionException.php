<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class ValidacionException extends RuntimeException
{
    public function __construct(public readonly array $errores)
    {
        parent::__construct("Datos invalidos");
    }
}
