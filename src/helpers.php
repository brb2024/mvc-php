<?php

declare(strict_types=1);

function e(mixed $valor): string
{
    return htmlspecialchars(
        is_scalar($valor) ? (string)$valor : '',
        ENT_QUOTES,
        "UTF-8"
    );
}
